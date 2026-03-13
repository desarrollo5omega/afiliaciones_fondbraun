<?php

/**
 *
 */

class Sistema_indexController extends Controllers_Abstract
{


	protected $_csrf_section = "login_admin";

	public function indexAction()
	{
		$contentModel = new Sistema_Model_DbTable_Content();
		$infopageModel = new Page_Model_DbTable_Informacion();
		$this->setLayout('page_page');
		$informacion = $infopageModel->getById(1);
		$this->_view->infopage = $informacion;
		$userModel = new Core_Model_DbTable_User();
		$this->_view->user = $userModel->getById(Session::getInstance()->get("kt_login_id"));
		$this->_view->conocenos = $contentModel->getList("content_section = 'Conocenos' AND  content_padre = 0  AND content_vermas > 0 ", "orden ASC");
		$this->_view->servicios = $contentModel->getList("content_section = 'Servicios' AND  content_padre = 0  AND content_vermas > 0 ", "orden ASC");
		$header = $this->_view->getRoutPHP('modules/page/Views/partials/header.php');
		$this->getLayout()->setData("header", $header);
		$footer = $this->_view->getRoutPHP('modules/sistema/Views/partials/footer.php');
		$this->getLayout()->setData("footer", $footer);
		$id = Session::getInstance()->get("kt_login_id");
		if (isset($id) && $id > 0) {
			$id = $this->_getSanitizedParam("id");
			$e = $this->_getSanitizedParam("e");
			$n = $this->_getSanitizedParam("n");
			header('Location: /sistema/panel/?id=' . $id . '&e=' . $e . '&n=' . $n);
		}
		$csrf = Session::getInstance()->get('csrf')[$this->_csrf_section];
		$this->_view->csrf = $csrf;
	}

	public function recuperarAction()
	{
		$contentModel = new Sistema_Model_DbTable_Content();

		$this->setLayout('page_page');
		$this->_view->conocenos = $contentModel->getList("content_section = 'Conocenos' AND  content_padre = 0  AND content_vermas > 0 ", "orden ASC");
		$this->_view->servicios = $contentModel->getList("content_section = 'Servicios' AND  content_padre = 0  AND content_vermas > 0 ", "orden ASC");
		$header = $this->_view->getRoutPHP('modules/page/Views/partials/header.php');
		$this->getLayout()->setData("header", $header);
		$footer = $this->_view->getRoutPHP('modules/page/Views/partials/footer.php');
		$this->getLayout()->setData("footer", $footer);
		$id = Session::getInstance()->get("kt_login_id");
		if (isset($id) && $id > 0) {
			header('Location: /sistema/panel');
		}
		$csrf = Session::getInstance()->get('csrf')[$this->_csrf_section];
		$this->_view->csrf = $csrf;
	}


	public function recuperar2Action()
	{
		$contentModel = new Sistema_Model_DbTable_Content();

		$this->setLayout('page_page');
		$this->_view->conocenos = $contentModel->getList("content_section = 'Conocenos' AND  content_padre = 0  AND content_vermas > 0 ", "orden ASC");
		$this->_view->servicios = $contentModel->getList("content_section = 'Servicios' AND  content_padre = 0  AND content_vermas > 0 ", "orden ASC");
		$header = $this->_view->getRoutPHP('modules/page/Views/partials/header.php');
		$this->getLayout()->setData("header", $header);
		$footer = $this->_view->getRoutPHP('modules/page/Views/partials/footer.php');
		$this->getLayout()->setData("footer", $footer);
		$id = Session::getInstance()->get("kt_login_id");
		if (isset($id) && $id > 0) {
			header('Location: /sistema/panel');
		}
		$csrf = Session::getInstance()->get('csrf')[$this->_csrf_section];
		$this->_view->csrf = $csrf;

		$email = $this->_getSanitizedParam("email");
		$userModel = new Administracion_Model_DbTable_Usuario();
		$existe = $userModel->getList(" user_email='$email' ", "");
		if (count($existe) > 0) {

			$usuario = $existe[0]->user_user;
			$aux = explode("@", $email);
			$clave = $aux[0] . (rand(1000, 9999));

			$user_id = $existe[0]->user_id;
			$clave_codificada = password_hash($clave, PASSWORD_DEFAULT);
			$userModel->editField($user_id, "user_password", $clave_codificada);

			$emailModel = new Core_Model_Mail();
			$asunto = "Recuperar contraseña FONDEBRAUN";
			$content = '
		<div style="background:#1C542A;background-color:#1C542A;Margin:0px auto;max-width:600px">
  <table align="center" border="0" cellpadding="0" cellspacing="0" role="presentation"
    style="background:#1C542A;background-color: #ffffff;
    width: 100%;
    border-top: 2px solid #1C542A;
    border-left: 2px solid #1C542A;
    border-right: 2px solid #1C542A;">
    <tbody>
      <tr>
        <td
          style="direction:ltr;font-size:0px;padding:20px 0;padding-bottom:5px;padding-left:10px;padding-top:5px;text-align:center;vertical-align:top">

          <div class="m_30761971433926308mj-column-per-33"
            style="font-size:13px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%">
            <table border="0" cellpadding="0" cellspacing="0" role="presentation" style="vertical-align:top"
              width="100%">
              <tbody>
                <tr>
                  <td align="center" class="m_30761971433926308txttocenter"
                    style="font-size:0px;padding:0px;word-break:break-word">
                    <table border="0" cellpadding="0" cellspacing="0" role="presentation"
                      style="border-collapse:collapse;border-spacing:0px">
                      <tbody>
                        <tr>
                          <td style="width:200px"><img height="auto" src="https://www.fondebraun.com/skins/page/images/logo.png"
                              style="border:0;display:block;outline:none;text-decoration:none;height:auto;width:100%"
                              width="125" class="CToWUd" data-bit="iit" jslog="138226; u014N:xr6bB; 53:WzAsMl0."></td>
                        </tr>
                      </tbody>
                    </table>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </td>
      </tr>
    </tbody>
  </table>
</div>
<div style="background:#1C542A; background-color:#1C542A; margin:0px auto;max-width:600px">
  <table align="center" border="0" cellpadding="0" cellspacing="0" role="presentation"
    style="background:#1C542A; background-1C542A:#1C542A; width:100%">
    <tbody>
      <tr>
        <td style="direction:ltr;font-size:0px;padding:20px;text-align:center;vertical-align:top">
          <div class="m_30761971433926308mj-column-per-100"
            style="font-size:13px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%">
            <table border="0" cellpadding="0" cellspacing="0" role="presentation" style="vertical-align:top"
              width="100%">
              <tbody>
                <tr>
                  <td align="center" class="m_30761971433926308nopad"
                    style="font-size:0px;padding:10px 0px;word-break:break-word">
                    <div
                      style="font-family:Roboto,Helvetica,sans-serif;font-size:18px;font-weight:600;line-height:1.2;text-align:start ;color:#ffffff">
                      
					  <p style="color:#ffffff"">Estimado asociado(a), estos son sus datos de acceso:</p><br>
					  <b>URL: </b><a href="https://www.fondebraun.com/sistema" style="color:#FFF;">https://www.fondebraun.com/sistema/</a><br>
					  <b>Usuario:</b> ' . $usuario . '<br>
					  <b>Contraseña:</b> ' . $clave . '<br>
                    </div>
                  </td>
                </tr>
               
              </tbody>
            </table>
          </div>
        </td>
      </tr>
    </tbody>
  </table>
</div>
		';

			$emailModel->getMail()->setFrom("notificationsfondebraun@gmail.com", "Notificaciones FONDEBRAUN");
			//$emailModel->getMail()->addBCC("soporteomega@omegawebsystems.com");
			$emailModel->getMail()->addAddress("" . $email);

			$emailModel->getMail()->Subject = $asunto;
			$emailModel->getMail()->msgHTML($content);
			$emailModel->getMail()->AltBody = $content;
			$emailModel->sed();

     $email = explode('@', $email);
     $email[0] = substr($email[0], 0, 5) . '***';
     $email = implode('@', $email);
			header("Location: /sistema/index/recuperar/?enviado=1&email=" . $email);
		} else {
			header("Location: /sistema/index/recuperar/?error=1");
		}
	}
}
