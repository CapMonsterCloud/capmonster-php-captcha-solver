<?php

/**
 * Gate for examples/: the manifest is valid and every example builds its request against the SDK of this checkout.
 *
 * 1. examples/index.json is a flat JSON object and every value is an existing file.
 * 2. Every example listed in the manifest is executed with a stub CapMonsterClient (no network, no API key): the example builds
 *    its request with the real SDK classes (wrong class, argument name or value fails here) and the stub
 *    calls toTask() on it. Each example runs twice: as is, and with the commented own-proxy blocks uncommented.
 * 3. Every task the stub receives is validated: non-empty `type`, parameters besides the type, no null/"undefined"
 *    values, a valid http(s) `websiteURL`, proxy address and port next to `proxyType`; the own-proxy run must
 *    actually send a proxy.
 *
 * Run from the repository root after `composer install`: php .github/scripts/check_examples.php
 */

$root = dirname(__DIR__, 2);
chdir($root);
$errors = [];

// 1. Manifest
$manifest = json_decode((string) file_get_contents('examples/index.json'), true);
if (!is_array($manifest) || array_is_list($manifest)) {
    fwrite(STDERR, "examples/index.json must be a flat JSON object\n");
    exit(1);
}
foreach ($manifest as $key => $path) {
    if (!is_string($path) || !is_file($path)) {
        $errors[] = "manifest entry '{$key}': file '" . (is_string($path) ? $path : '?') . "' does not exist";
    }
}

/**
 * @param array<string, mixed> $task
 *
 * @return list<string> problems found in a task built by the SDK
 */
function validateTask(array $task): array
{
    $problems = [];
    if (!isset($task['type']) || !is_string($task['type']) || $task['type'] === '') {
        $problems[] = 'task type is missing';
    }
    if (count($task) < 2) {
        $problems[] = 'task has no parameters besides the type';
    }
    $walk = static function (mixed $value, string $where) use (&$walk, &$problems): void {
        if ($value === null || $value === 'undefined' || $value === 'null' || $value === '[object Object]') {
            $problems[] = $where . ' = ' . json_encode($value);
        } elseif (is_array($value)) {
            foreach ($value as $key => $item) {
                $walk($item, $where . '.' . $key);
            }
        }
    };
    $walk($task, 'task');
    if (array_key_exists('websiteURL', $task)) {
        $parts = is_string($task['websiteURL']) ? parse_url($task['websiteURL']) : false;
        if (!is_array($parts) || !in_array($parts['scheme'] ?? '', ['http', 'https'], true) || empty($parts['host'])) {
            $problems[] = 'websiteURL is not a valid http(s) URL: ' . json_encode($task['websiteURL']);
        }
    }
    if (array_key_exists('proxyType', $task)) {
        foreach (['proxyAddress', 'proxyPort'] as $field) {
            if (empty($task[$field])) {
                $problems[] = "proxyType is set but {$field} is missing";
            }
        }
    }

    return $problems;
}

// 2. Run every example against the stub client
$tmp = sys_get_temp_dir() . '/examples-check-' . getmypid();
mkdir($tmp);
$stub = $tmp . '/stub.php';
file_put_contents($stub, <<<'STUB'
<?php
namespace CapMonsterCloud {
    use CapMonsterCloud\Requests\CaptchaRequest;

    final class CapMonsterClient
    {
        public function __construct(ClientOptions $options, mixed $transport = null)
        {
        }

        /** @return array<string, mixed> */
        public function solve(CaptchaRequest $request): array
        {
            echo 'TASK ' . json_encode($request->toTask(), JSON_UNESCAPED_SLASHES) . "\n";

            return ['stub' => true];
        }

        public function getBalance(): float
        {
            return 0.0;
        }
    }
}
STUB);
// The stub is defined before the SDK autoloader can load the real final class; ClientOptions and requests stay real.
$autoload = $tmp . '/autoload.php';
file_put_contents($autoload, "<?php\nrequire getcwd() . '/vendor/autoload.php';\nrequire " . var_export($stub, true) . ";\n");

$runs = 0;
foreach (array_unique(array_filter($manifest, 'is_string')) as $file) {
    if (!is_file($file)) {
        continue;
    }
    $source = (string) file_get_contents($file);
    $variants = ['base' => $source];
    if (preg_match('/^\/\*$/m', $source)) {
        // Drop the standalone `/*` and `*/` lines; call solve() before every later `$request =` so each request is checked.
        $uncommented = preg_replace('/^(\/\*|\*\/)\n/m', '', $source);
        $first = true;
        $uncommented = preg_replace_callback('/^\$request = /m', static function (array $m) use (&$first): string {
            if ($first) {
                $first = false;

                return $m[0];
            }

            return "\$client->solve(\$request);\n" . $m[0];
        }, (string) $uncommented);
        $variants['with-proxy-block'] = $uncommented;
    }
    foreach ($variants as $name => $code) {
        $copy = $tmp . '/' . basename($file, '.php') . '.' . $name . '.php';
        file_put_contents($copy, $code);
        $out = [];
        exec(escapeshellarg(PHP_BINARY) . ' -d auto_prepend_file=' . escapeshellarg($autoload) . ' ' . escapeshellarg($copy) . ' 2>&1', $out, $status);
        $runs++;
        if ($status !== 0 || !str_contains(implode("\n", $out), 'TASK {')) {
            $errors[] = "{$file} ({$name}): " . implode(' | ', array_slice($out, 0, 5));
            continue;
        }
        $tasks = [];
        foreach ($out as $line) {
            if (str_starts_with($line, 'TASK ')) {
                $task = json_decode(substr($line, 5), true);
                $tasks[] = is_array($task) ? $task : [];
            }
        }
        foreach ($tasks as $task) {
            $problems = validateTask($task);
            if ($problems) {
                $errors[] = "{$file} ({$name}): invalid task: " . implode('; ', $problems);
            }
        }
        if ($name === 'with-proxy-block' && !array_key_exists('proxyType', end($tasks) ?: [])) {
            $errors[] = "{$file} ({$name}): own-proxy block is uncommented but the request has no proxy";
        }
    }
}

array_map('unlink', glob($tmp . '/*'));
rmdir($tmp);

if ($errors) {
    fwrite(STDERR, implode("\n", $errors) . "\n");
    exit(1);
}
echo 'OK: ' . count($manifest) . ' manifest entries, ' . $runs . " example runs\n";
