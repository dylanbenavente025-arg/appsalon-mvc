<?php

namespace Classes;

use PHPMailer\PHPMailer\PHPMailer;
use Exception; // Es buena práctica importar la clase Exception

class Email {

    public $email;
    public $nombre;
    public $token;

    public function __construct($email, $nombre, $token)
    {
        $this->email = $email;
        $this->nombre = $nombre;
        $this->token = $token;
    }

    public function enviarConfirmacion() {

        $mensaje = null;

        // Crear el objeto de email
        $mail = new PHPMailer(true);

        try {
            //Configurar SMTP
            $mail->isSMTP();
            $mail->Host = $_ENV['EMAIL_HOST'];
            $mail->SMTPAuth = true;
            $mail->Username = $_ENV['EMAIL_USER'];
            $mail->Password = $_ENV['EMAIL_PASS'];
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = $_ENV['EMAIL_PORT'];

            //Remitente y destinatario
            $mail->setFrom('cuentas@appsalon.com', 'App Salon');
            $mail->addAddress($this->email, $this->nombre); // Enviar al email del usuario

            //Contenido del Email
            $mail->isHTML(true);
            $mail->CharSet = 'UTF-8';
            $mail->Subject = 'Confirma tu cuenta';
            
            $contenido = '<html>';
            $contenido .= '<body>';
            $contenido .= '<p><strong>Hola ' . $this->nombre . '</strong>, has creado tu cuenta en AppSalon.com. Por favor, confírmala presionando el siguiente enlace:</p>';
            $contenido .= "<p>Presiona aquí: <a href='" . $_ENV['APP_URL'] . "/confirmar-cuenta?token=" . $this->token . "'>Confirmar Cuenta</a></p>";
            $contenido .= '<p>Si no solicitaste esta cuenta, puedes ignorar este correo.</p>';
            $contenido .= '</body>';
            $contenido .= '</html>';

            $mail->Body = $contenido;
            
            //Enviar el email
            $mail->send();

        } catch (Exception $e) {
            // Manejar el error
            error_log("Error al enviar correo de confirmación: {$mail->ErrorInfo}");
        }
    }

    public function enviarInstrucciones() {
        
        //Crear el objeto de email
        $mail = new PHPMailer(true);

        try {
            //Configurar SMTP
            $mail->isSMTP();
            $mail->Host = $_ENV['EMAIL_HOST'];
            $mail->SMTPAuth = true;
            $mail->Username = $_ENV['EMAIL_USER'];
            $mail->Password = $_ENV['EMAIL_PASS'];
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = $_ENV['EMAIL_PORT'];

            //Remitente y destinatario
            $mail->setFrom('cuentas@appsalon.com', 'App Salon');
            $mail->addAddress($this->email, $this->nombre); // Enviar al email del usuario

            //Contenido del Email
            $mail->isHTML(true);
            $mail->CharSet = 'UTF-8';
            $mail->Subject = 'Reestablece tu password';
        
            $contenido = '<html>';
            $contenido .= '<body>';
            $contenido .= '<p><strong>Hola ' . $this->nombre . '</strong>, has solicitado reestablecer tu password. Sigue el siguiente enlace para hacerlo.</p>';
            $contenido .= "<p>Presiona aquí: <a href='" . $_ENV['APP_URL'] . "/recuperar?token=" . $this->token . "'>Reestablecer Password</a></p>";
            $contenido .= '<p>Si no solicitaste este cambio, puedes ignorar este correo.</p>';
            $contenido .= '</body>';
            $contenido .= '</html>';

            $mail->Body = $contenido;
            
            //Enviar el email
            $mail->send();

        } catch (Exception $e) {
            // Manejar el error
            error_log("Error al enviar instrucciones de recuperación: {$mail->ErrorInfo}");
        }
    }
}
?>