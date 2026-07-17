<?php
require __DIR__.'/../vendor/autoload.php';

use Illuminate\Container\Container;
use Illuminate\Database\MySqlConnection;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Facade;

$connection = new MySqlConnection(null, 'giscert_certification_portal', '', [
    'driver'=>'mysql','charset'=>'utf8mb4','collation'=>'utf8mb4_unicode_ci','prefix'=>'',
]);
$connection->useDefaultSchemaGrammar();
$statements=[];
$schema = new class($connection, $statements) {
    public array $sql=[];
    public function __construct(private $connection, &$statements){$this->sql=&$statements;}
    public function create($table, $callback): void {
        $blueprint=new Blueprint($this->connection,$table);$blueprint->create();$callback($blueprint);
        foreach($blueprint->toSql() as $sql)$this->sql[]=$sql.';';
    }
    public function table($table,$callback): void {
        $blueprint=new Blueprint($this->connection,$table,$callback);
        foreach($blueprint->toSql() as $sql)$this->sql[]=$sql.';';
    }
    public function dropIfExists($table): void {}
};
$container=new Container();$container->instance('db.schema',$schema);Facade::setFacadeApplication($container);
foreach(glob(__DIR__.'/../database/migrations/*.php') as $file){$migration=require $file;$migration->up();}
$header="-- GIS Certification Portal - standalone MySQL/MariaDB schema\n-- Generated from Laravel migrations. Prefer: php artisan migrate --force\nSET NAMES utf8mb4;\nSET FOREIGN_KEY_CHECKS=0;\n\n";
$footer="\nSET FOREIGN_KEY_CHECKS=1;\n";
file_put_contents(__DIR__.'/../database/schema/giscert_certification_portal.sql',$header.implode("\n\n",$statements).$footer);
echo count($statements)." statements generated\n";
