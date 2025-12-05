<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| -------------------------------------------------------------------
| DATABASE CONNECTIVITY SETTINGS
| -------------------------------------------------------------------
| This file will contain the settings needed to access your database.
|
| For complete instructions please consult the 'Database Connection'
| page of the User Guide.
|
| -------------------------------------------------------------------
| EXPLANATION OF VARIABLES
| -------------------------------------------------------------------
|
|	['dsn']      The full DSN string describe a connection to the database.
|	['hostname'] The hostname of your database server.
|	['username'] The username used to connect to the database
|	['password'] The password used to connect to the database
|	['database'] The name of the database you want to connect to
|	['dbdriver'] The database driver. e.g.: mysqli.
|			Currently supported:
|				 cubrid, ibase, mssql, mysql, mysqli, oci8,
|				 odbc, pdo, postgre, sqlite, sqlite3, sqlsrv
|	['dbprefix'] You can add an optional prefix, which will be added
|				 to the table name when using the  Query Builder class
|	['pconnect'] TRUE/FALSE - Whether to use a persistent connection
|	['db_debug'] TRUE/FALSE - Whether database errors should be displayed.
|	['cache_on'] TRUE/FALSE - Enables/disables query caching
|	['cachedir'] The path to the folder where cache files should be stored
|	['char_set'] The character set used in communicating with the database
|	['dbcollat'] The character collation used in communicating with the database
|				 NOTE: For MySQL and MySQLi databases, this setting is only used
| 				 as a backup if your server is running PHP < 5.2.3 or MySQL < 5.0.7
|				 (and in table creation queries made with DB Forge).
| 				 There is an incompatibility in PHP with mysql_real_escape_string() which
| 				 can make your site vulnerable to SQL injection if you are using a
| 				 multi-byte character set and are running versions lower than these.
| 				 Sites using Latin-1 or UTF-8 database character set and collation are unaffected.
|	['swap_pre'] A default table prefix that should be swapped with the dbprefix
|	['encrypt']  Whether or not to use an encrypted connection.
|
|			'mysql' (deprecated), 'sqlsrv' and 'pdo/sqlsrv' drivers accept TRUE/FALSE
|			'mysqli' and 'pdo/mysql' drivers accept an array with the following options:
|
|				'ssl_key'    - Path to the private key file
|				'ssl_cert'   - Path to the public key certificate file
|				'ssl_ca'     - Path to the certificate authority file
|				'ssl_capath' - Path to a directory containing trusted CA certificats in PEM format
|				'ssl_cipher' - List of *allowed* ciphers to be used for the encryption, separated by colons (':')
|				'ssl_verify' - TRUE/FALSE; Whether verify the server certificate or not ('mysqli' only)
|
|	['compress'] Whether or not to use client compression (MySQL only)
|	['stricton'] TRUE/FALSE - forces 'Strict Mode' connections
|							- good for ensuring strict SQL while developing
|	['ssl_options']	Used to set various SSL options that can be used when making SSL connections.
|	['failover'] array - A array with 0 or more data for connections if the main should fail.
|	['save_queries'] TRUE/FALSE - Whether to "save" all executed queries.
| 				NOTE: Disabling this will also effectively disable both
| 				$this->db->last_query() and profiling of DB queries.
| 				When you run a query, with this setting set to TRUE (default),
| 				CodeIgniter will store the SQL statement for debugging purposes.
| 				However, this may cause high memory usage, especially if you run
| 				a lot of SQL queries ... disable this to avoid that problem.
|
| The $active_group variable lets you choose which connection group to
| make active.  By default there is only one group (the 'default' group).
|
| The $query_builder variables lets you determine whether or not to load
| the query builder class.
*/

/*
$active_group = 'mysqltest';
$query_builder = TRUE;
$db['mysqltest'] = array(
	'dsn'	=> '',
	'hostname' => 'localhost',
	'username' => 'root',
	'password' => '',
	'database' => 'test',
	'dbdriver' => 'mysqli',
	'dbprefix' => '',
	'pconnect' => TRUE,
	'db_debug' => FALSE,
	'cache_on' => FALSE,
	'cachedir' => '',
	'char_set' => 'utf8',
	'dbcollat' => 'utf8_general_ci',
	'swap_pre' => '',
	'encrypt' => FALSE,
	'compress' => FALSE,
	'stricton' => FALSE,
	'failover' => array(),
	'save_queries' => TRUE
); */

$query_builder = TRUE;
$active_record = TRUE;

$db['db2']['hostname'] = "ibm:DRIVER={IBM DB2 ODBC DRIVER};DATABASE=RSDDB52;HOSTNAME=10.0.118.60;PORT=60022;PROTOCOL=TCPIP;";
$db['db2']['username'] = 'db2inst1';
$db['db2']['password'] = '123456';
$db['db2']['database'] = 'RSDDB52';
$db['db2']['dbdriver'] = 'pdo';
$db['db2']['dbprefix'] = '';
$db['db2']['pconnect'] = TRUE;
$db['db2']['db_debug'] = TRUE;
$db['db2']['cache_on'] = FALSE;
$db['db2']['cachedir'] = '';
$db['db2']['char_set'] = 'utf8';
$db['db2']['dbcollat'] = 'utf8_general_ci';
$db['db2']['swap_pre'] = '';
$db['db2']['autoinit'] = TRUE;
$db['db2']['stricton'] = FALSE;

$active_group = "misdb";
$tnsname ='(DESCRIPTION=(ADDRESS=(PROTOCOL=TCP)(HOST=10.0.115.54)(PORT=1521))(CONNECT_DATA=(SERVER=DEDICATED)(SERVICE_NAME=DB19C2)))';
$db['misdb']['hostname'] = $tnsname;
$db['misdb']['username'] = "edw";
$db['misdb']['password'] = "welcome12";
$db['misdb']['database'] = "DB19C2";
$db['misdb']['dbdriver'] = "oci8";
$db['misdb']['dbprefix'] = "";
$db['misdb']['pconnect'] = TRUE;
$db['misdb']['db_debug'] = TRUE;
$db['misdb']['cache_on'] = FALSE;
$db['misdb']['cachedir'] = "";
$db['misdb']['char_set'] = "utf8";
$db['misdb']['dbcollat'] = "utf8_general_ci";
$db['misdb']['swap_pre'] = "";
$db['misdb']['autoinit'] = TRUE;
$db['misdb']['stricton'] = FALSE;

// $active_group = "dbdlt";
$tnsname2 ='(DESCRIPTION=(ADDRESS=(PROTOCOL=TCP)(HOST=10.0.90.27)(PORT=1521))(CONNECT_DATA=(SERVER=DEDICATED)(SERVICE_NAME=SSIA)))';
$db['dbdlt']['hostname'] = $tnsname2;
$db['dbdlt']['username'] = "DATAMART";
$db['dbdlt']['password'] = "d3vDTMm4rt97";
$db['dbdlt']['database'] = "SSIA";
$db['dbdlt']['dbdriver'] = "oci8";
$db['dbdlt']['dbprefix'] = "";
$db['dbdlt']['pconnect'] = TRUE;
$db['dbdlt']['db_debug'] = TRUE;
$db['dbdlt']['cache_on'] = FALSE;
$db['dbdlt']['cachedir'] = "";
$db['dbdlt']['char_set'] = "utf8";
$db['dbdlt']['dbcollat'] = "utf8_general_ci";
$db['dbdlt']['swap_pre'] = "";
$db['dbdlt']['autoinit'] = TRUE;
$db['dbdlt']['stricton'] = FALSE;

$tnsname3 ='(DESCRIPTION=(ADDRESS=(PROTOCOL=TCP)(HOST=10.0.119.23)(PORT=1521))(CONNECT_DATA=(SERVER=DEDICATED)(SERVICE_NAME=EDW)))';
$db['dbdwh']['hostname'] = $tnsname3;
$db['dbdwh']['username'] = "USR4STG";
$db['dbdwh']['password'] = "passwordstg";
$db['dbdwh']['database'] = "EDW";
$db['dbdwh']['dbdriver'] = "oci8";
$db['dbdwh']['dbprefix'] = "";
$db['dbdwh']['pconnect'] = TRUE;
$db['dbdwh']['db_debug'] = TRUE;
$db['dbdwh']['cache_on'] = FALSE;
$db['dbdwh']['cachedir'] = "";
$db['dbdwh']['char_set'] = "utf8";
$db['dbdwh']['dbcollat'] = "utf8_general_ci";
$db['dbdwh']['swap_pre'] = "";
$db['dbdwh']['autoinit'] = TRUE;
$db['dbdwh']['stricton'] = FALSE;

