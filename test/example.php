<?php

use evo\cli\Cli;

require_once __DIR__.'/../vendor/autoload.php';

$Cli = Cli::I();

/**
 *  php C:/UniserverZ/www/evo/Cli/test/example.php -h
 */
//Register command line arguments [$Cli::OPT_VALUE_EXPECTED=>true]
$Cli->setArgument('a', 'about', 'Show this help document');

$Cli->setArgument('b', 'beta', 'Boolean flag argument -b, default value is true');

$Cli->setArgument('d', 'delta', 'A value expected argument that accepts a value -d=1, default value is false', [
    $Cli::OPT_VALUE_EXPECTED => true,
]);
$Cli->setArgument('e', 'epsilon', 'A value expected argument, where the value must pass validation, default value is false', [
    $Cli::OPT_VALUE_EXPECTED => true,
    $Cli::OPT_MUST_VALIDATE => fn($k,$v)=>strlen($v)
]);
$Cli->setArgument('f', 'phi', 'a multiple value expected argument -g=1 -g=2 -g=3, default is an empty array []', [
    $Cli::OPT_MULTIPLE_EXPECTED => true,
]);

//---------
$Cli->setArgument('g', 'gamma', 'Boolean flag argument -b, with an arbitrary default value', [
    $Cli::OPT_DEFAULT_VALUE => 'gamma'
]);

$Cli->setArgument('h', 'heta', 'A value expected argument that accepts a value -d=1, with an arbitrary default value', [
    $Cli::OPT_VALUE_EXPECTED => true,
    $Cli::OPT_DEFAULT_VALUE => function(){
        return 'heta';
    }
]);
$Cli->setArgument('i', 'iota', 'A value expected argument, where the value must pass validation', [
    $Cli::OPT_VALUE_EXPECTED => true,
    $Cli::OPT_MUST_VALIDATE => fn($k,$v)=>strlen($v),
    $Cli::OPT_DEFAULT_VALUE => 'iota'
]);
$Cli->setArgument('k', 'kappa', 'a multiple value expected argument -g=1 -g=2 -g=3, with an arbitrary default value', [
    $Cli::OPT_MULTIPLE_EXPECTED => true,
    $Cli::OPT_DEFAULT_VALUE => false
]);




if($Cli->isEmptyRequest() || $Cli->getRequest('a')){
    $Cli->printHelpDoc();
}
