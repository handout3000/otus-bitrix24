<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
IncludeModuleLangFile($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/intranet/public/crm/configs/info/index.php");
$APPLICATION->SetTitle(GetMessage("CRM_TITLE"));
?> 
<?
$crmImageSuffix = in_array(LANGUAGE_ID, ['en', 'de'], true) ? '-' . LANGUAGE_ID : '';
$crmInfo = str_replace(
	['/upload/crm/cim/01.png', '/upload/crm/cim/03.png'],
	[
		'/upload/crm/cim/01' . $crmImageSuffix . '.webp',
		'/upload/crm/cim/03' . $crmImageSuffix . '.webp',
	],
	GetMessage('CRM_INFO')
);
?>
<?=$crmInfo?>
<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>
