<?php
$root=dirname(__DIR__); $errors=[];
foreach (glob($root.'/{controllers,models,helpers,config}/*.php', GLOB_BRACE) as $file) { exec('php -l '.escapeshellarg($file), $out, $code); if ($code!==0) $errors[]=$file; }
foreach (['database/schema.sql','database/seed.sql','index.php','.htaccess','README.md'] as $required) if (!is_file($root.'/'.$required)) $errors[]=$required;
if ($errors) { echo "FAILED\n".implode("\n",$errors)."\n"; exit(1); }
echo "All checks passed\n";
