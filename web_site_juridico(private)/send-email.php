<?php
//senha do email textestudos@gmail.com é:       abc123@321cba
//senha do app:                                 czgj gpiy dsyj elzv


require './PHPMailer/Exception.php';
require './PHPMailer/PHPMailer.php';
require './PHPMailer/OAuth.php';
require './PHPMailer/POP3.php';
require './PHPMailer/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

    echo "<pre>";
    print_r($_POST);
    echo "</pre>";

    echo"<br />";

   class Mensagem{
        private $destinatario=null;
        private $Assunto=null;
        private $Mensagem=null;

            public function __get($attr){
                return $this->$attr;
            }

            public function __set($attr, $valor){
                $this->$attr=$valor;
            }

            public function mensagemValida(){
                //validação dos dados 
                if(empty($this->destinatario) || empty($this->Assunto) || empty($this->Mensagem) ){
                    echo "Um dos campos esta vazio";
                        die();
                }

             }
        }

$Mensagem= new Mensagem;


 $mensagemconstrucao = "<strong>Emial: {$_POST['email']}</strong> <br/> <br />{$_POST['mensagem']}";

echo $mensagemconstrucao;


$Mensagem->__set('destinatario', $_POST['Nome']);
$Mensagem->__set('Assunto', $_POST['assunto']);
$Mensagem->__set('Mensagem',  $mensagemconstrucao);

$Mensagem->mensagemValida();
echo "<br />";

    echo "<pre>";
    print_r($Mensagem);
    echo "</pre>";


$mail = new PHPMailer(true);

try {
    //Server settings
    $mail->SMTPDebug = SMTP::DEBUG_SERVER;                      //Enable verbose debug output
    $mail->isSMTP();                                            //Send using SMTP
    $mail->Host       = 'smtp.gmail.com';                     //Set the SMTP server to send through
    $mail->SMTPAuth   = true;                                   //Enable SMTP authentication
    $mail->Username   = 'textestudos@gmail.com';                     //SMTP username
    $mail->Password   = 'czgj gpiy dsyj elzv';                               //SMTP password
    $mail->SMTPSecure = 'tls';            //Enable implicit TLS encryption
    $mail->Port       = 587;                                    //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`

    //Recipients
    $mail->setFrom('textestudos@gmail.com', $Mensagem->__get('destinatario'));
    $mail->addAddress('textestudos@gmail.com', $Mensagem->__get('destinatario'));     //Add a recipient
    //$mail->addAddress('ellen@example.com');               //Name is optional
    //$mail->addReplyTo('info@example.com', 'Information');
    //$mail->addCC('cc@example.com');
    //$mail->addBCC('bcc@example.com');

    //Attachments
    //$mail->addAttachment('/var/tmp/file.tar.gz');         //Add attachments
    //$mail->addAttachment('/tmp/image.jpg', 'new.jpg');    //Optional name

    //Content
    $mail->isHTML(true);                                  //Set email format to HTML
    $mail->Subject = $Mensagem->__get('Assunto');
    $mail->Body    = $Mensagem->__get('Mensagem');
    $mail->AltBody =  $Mensagem->__get('Mensagem');

    $mail->send();
    echo '  mensagemenviada com exito';
} catch (Exception $e) {
    echo "o erro em questão= {$mail->ErrorInfo}";
}


?>
