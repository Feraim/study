<?php
declare(strict_types=1); //activa el tipado estricto en este archivo para que los parámetros y el retorno PDO coincidan con exactitud.

final class Database //define la clase de conexión. final indica que no está pensada para heredarse.
{
    public static function connect( //método público y estático (static) para poder llamarlo como Database::connect() sin tener que instanciar new Database() antes.
        string $host = 'localhost',
        string $database = 'prueba',
        string $user = 'root',
        string $password = '',
        string $charset = 'utf8mb4',
    /*En el codigo estos no son atributos, sino argumentos, por eso esta en un metodo connect
    Si los pusieras como propiedades de Database (private string $host;), Database se convertiría en un objeto que guarda datos de configuración y luego crea conexiones.
    Al pasarlos a connect(...), el método simplemente toma esos datos, arma el $dsn y las $options, crea new PDO(...) y te devuelve el objeto PDO listo para trabajar.
    Un constructor (__construct()) se ejecuta cuando haces new Database() (para inicializar las propiedades de una instancia).
    Un método static (Database::connect()) pertenece a la clase, no a una instancia concreta, y se llama sin hacer new Database(). 
    Por eso no necesita un constructor que rellene propiedades de instancia.*/

    ): PDO {
        $dsn = "mysql:host={$host};dbname={$database};charset={$charset}"; //intenta abrir la conexión y devuelve el objeto PDO si todo va bien.

        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];

        try {
            return new PDO($dsn, $user, $password, $options); //intenta abrir la conexión y devuelve el objeto PDO si todo va bien.
        } catch (PDOException $e) {
            error_log('Error de conexión PDO: ' . $e->getMessage());
            exit('No se pudo conectar a la base de datos.');
        }
    }
}