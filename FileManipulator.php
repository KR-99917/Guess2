<?php
// FileManipulator.php

// 引数の数チェック
if ($argc < 2) {
    echo "Usage:\n";
    echo "  php FileManipulator.php reverse <input> <output>\n";
    echo "  php FileManipulator.php copy <input> <output>\n";
    echo "  php FileManipulator.php duplicate-contents <input> <n>\n";
    echo "  php FileManipulator.php replace-string <input> <needle> <newstring>\n";
    exit(1);
}

// コマンド取得
$command = $argv[1];

switch ($command) {
    case "reverse":
        if ($argc !== 4) {
            echo "Error: reverse requires 2 arguments (input output)\n";
            exit(1);
        }
        $input = $argv[2];
        $output = $argv[3];

        if (!file_exists($input)) {
            echo "Error: input file not found: $input\n";
            exit(1);
        }

        $content = file_get_contents($input);
        $reversed = strrev($content);
        file_put_contents($output, $reversed);

        echo "Reversed content written to $output\n";
        break;

    case "copy":
        if ($argc !== 4) {
            echo "Error: copy requires 2 arguments (input output)\n";
            exit(1);
        }
        $input = $argv[2];
        $output = $argv[3];

        if (!file_exists($input)) {
            echo "Error: input file not found: $input\n";
            exit(1);
        }

        copy($input, $output);
        echo "Copied $input to $output\n";
        break;

    case "duplicate-contents":
        if ($argc !== 4) {
            echo "Error: duplicate-contents requires 2 arguments (input n)\n";
            exit(1);
        }
        $input = $argv[2];
        $n = (int)$argv[3];

        if (!file_exists($input)) {
            echo "Error: input file not found: $input\n";
            exit(1);
        }
        if ($n <= 0) {
            echo "Error: n must be a positive integer\n";
            exit(1);
        }

        $content = file_get_contents($input);
        $duplicated = str_repeat($content, $n);

        file_put_contents($input, $duplicated);
        echo "Duplicated contents of $input $n times\n";
        break;

    case "replace-string":
        if ($argc !== 5) {
            echo "Error: replace-string requires 3 arguments (input needle newstring)\n";
            exit(1);
        }
        $input = $argv[2];
        $needle = $argv[3];
        $newstring = $argv[4];

        if (!file_exists($input)) {
            echo "Error: input file not found: $input\n";
            exit(1);
        }

        $content = file_get_contents($input);
        $replaced = str_replace($needle, $newstring, $content);

        file_put_contents($input, $replaced);
        echo "Replaced '$needle' with '$newstring' in $input\n";
        break;

    default:
        echo "Error: Unknown command '$command'\n";
        exit(1);
}
