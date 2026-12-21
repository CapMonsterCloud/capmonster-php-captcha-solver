<?php

/**
 * Gate for examples/: the manifest is valid and every example builds its request against the SDK of this checkout.
 *
 * 1. examples/index.json is a flat JSON object and every value is an existing file.
 * 2. Every example listed in the manifest is executed with a stub CapMonsterClient (no network, no API key): the example builds
 *    its request with the real SDK classes (wrong class, argument name or value fails here) and the stub
 *    calls toTask() on it. Each example runs twice: as is, and with the commented own-proxy blocks uncommented.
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
