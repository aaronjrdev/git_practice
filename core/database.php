<?php
 require_once __DIR__ . '/../config/config.php';


    class Database{
        
        protected $pdo;

        public function __construct(){

            $config = new Credentials();
            $credential = $config->getCredentials();

            try{

                


                if(is_array($credential)){
                     $dsn = "mysql:host=" . $credential['host'] . ";dbname=" . $credential['dbname'] . ";charset=" . $credential['charset'];
                     $this->pdo = new PDO($dsn , $credential['user'] , $credential['password']);
                     $this->pdo->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
                    $this->pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE,PDO::FETCH_ASSOC);
                     $this->pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES,false);
                }else{
                     echo "$config is not an array";
                 }
                

            }catch(PDOException $e){

                error_log('Connection failed: ' . $e->getMessage());
                echo "Connection failed: " . $e->getMessage();
                return null;

            }


            
        }


        public function getConnection(){
            return $this->pdo;
        }

    }

?>