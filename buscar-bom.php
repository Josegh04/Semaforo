<?php
$fix  = in_array('fix', $argv);
$base = __DIR__;
$dirs = ['app', 'bootstrap', 'config', 'routes', 'public', 'database', 'resources', 'lang'];
$hallados = 0;

foreach ($dirs as $d) {
    if (!is_dir("$base/$d")) continue;

    $it = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator("$base/$d", FilesystemIterator::SKIP_DOTS)
    );

    foreach ($it as $f) {
        $p = $f->getPathname();
        if (substr($p, -4) !== '.php' || strpos($p, '.blade.php') !== false) continue;

        $c = file_get_contents($p);
        $n = $c;
        $problemas = [];

        if (substr($n, 0, 3) === "\xEF\xBB\xBF") {
            $problemas[] = 'BOM al inicio';
            $n = substr($n, 3);
        }
        if (preg_match('/^\s+<\?php/', $n)) {
            $problemas[] = 'espacios antes de <?php';
            $n = ltrim($n);
        }
        if (preg_match('/\?>\s+$/', $n)) {
            $problemas[] = 'espacio o salto después de ?>';
            $n = preg_replace('/\?>\s+$/', '?>', $n);
        }

        if ($problemas) {
            $hallados++;
            echo str_replace($base, '', $p) . ' => ' . implode(', ', $problemas) . PHP_EOL;
            if ($fix) file_put_contents($p, $n);
        }
    }
}

echo $hallados ? "\nArchivos con problema: $hallados" . ($fix ? " (corregidos)" : "") . PHP_EOL
            : "No se encontró ningún problema." . PHP_EOL;