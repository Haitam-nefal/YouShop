<?php



class ConnectDb
{
    private const DSN = "mysql:host=localhost;dbname=youshop";
    protected const USER_NAME = "root";
    protected const PASSWORD = "";



    public static function connectToDataBase()
    {

        try {
            $pdo = new PDO(self::DSN, self::USER_NAME, self::PASSWORD);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            return $pdo;
        } catch (PDOException $e) {
            echo "Message : " . $e->getMessage() . "</br>";
            echo "File : " . $e->getFile() . "</br>";
        }
    }

}
