<?if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    exit;
}?>

<?php
if (!defined('ADMIN_SECTION') || ADMIN_SECTION !== true) {
    ShowError(GetMessage('CMDESKTOP_TDEF_PUBLIC'));

    return;
}

use Bitrix\Main\Page\Asset;

CJSCore::Init(['admin_interface']);

if (!defined('BX_GADGET_DEFAULT')) {
    define('BX_GADGET_DEFAULT', true); ?>
	<script type="text/javascript">
		var updateURL = '<?php echo CUtil::JSEscape(htmlspecialcharsback($arResult['UPD_URL'])); ?>';
		var bxsessid = '<?php echo CUtil::JSEscape(bitrix_sessid()); ?>';
		var language_id = '<?php echo CUtil::JSEscape(LANGUAGE_ID); ?>';

		var langGDError1 = '<?php echo CUtil::JSEscape(GetMessage('CMDESKTOP_TDEF_ERR1')); ?>';
		var langGDError2 = '<?php echo CUtil::JSEscape(GetMessage('CMDESKTOP_TDEF_ERR2')); ?>';
		var langGDConfirm1 = '<?php echo CUtil::JSEscape(GetMessage('CMDESKTOP_TDEF_CONF')); ?>';
		var langGDClearConfirm = '<?php echo CUtil::JSEscape(GetMessage('CMDESKTOP_TDEF_CLEAR_CONF')); ?>';
		var langGDCancel = "<?echo CUtil::JSEscape(GetMessage('CMDESKTOP_TDEF_CANCEL')); ?>";

	</script>
	<?if ($arResult['PERMISSION'] > 'R') { ?>
		<script>
			var urlTemplate = '<?php echo $this->__folder; ?>';
			var gd_ajax = '<?php echo $arResult['ID']; ?>';
		</script>

		<?php
        Asset::getInstance()->addJs($this->__folder.'/../../script.js');
	    Asset::getInstance()->addJs($this->__folder.'/script_admin.js');
	    ?>
	<?}?>
	<?php
}?>

<?if ($arResult['PERMISSION'] > 'R') {?>

	<?$allGD = [];
    foreach ($arResult['ALL_GADGETS'] as $gd) {
        $allGD[] = [
            'ID' => $gd['ID'],
            'TEXT' => '<div style="text-align: left;">'.(isset($gd['ICON1']) && $gd['ICON1'] ? '<img src="'.$gd['ICON'].'" align="left">' : '').
                '<b>'.htmlspecialcharsbx($gd['NAME']).'</b><br>'.htmlspecialcharsbx($gd['DESCRIPTION']).'</div>',
        ];
    }

    $aContext = [];

    $arGadgetGroups = [];
    foreach ($arResult['GROUPS'] as $arGroup) {
        $arGadgets = [];
        foreach ($arGroup['GADGETS'] as $gadget) {
            if (array_key_exists($gadget, $arResult['ALL_GADGETS'])) {
                $arGadgets[] = [
                    'TEXT' => $arResult['ALL_GADGETS'][$gadget]['NAME'],
                    'TITLE' => $arResult['ALL_GADGETS'][$gadget]['DESCRIPTION'],
                    'ACTION' => "getGadgetHolder('".addslashes($arResult['ID'])."').Add('".addslashes($arResult['ALL_GADGETS'][$gadget]['ID'])."')",
                    'ACTION' => "Dashboard.getInstance().addWidget('".addslashes($arResult['ALL_GADGETS'][$gadget]['ID'])."')",
                ];
            }
        }

        $arGadgetGroups[] = [
            'TEXT' => $arGroup['NAME'],
            'TITLE' => $arGroup['DESCRIPTION'],
            'MENU' => $arGadgets,
        ];
    }
    $arGadgetsButton =
        [
            'TEXT' => GetMessage('CMDESKTOP_TDEF_ADD_BUTTON'),
            'MENU' => $arGadgetGroups,
            'ICON' => 'btn_desktop_gadgets',
        ];

    $arSettingsMenu = [
        /* array(
            "TEXT" => GetMessage("CMDESKTOP_TDEF_DESKTOP_ADD"),
            "TITLE" => GetMessage("CMDESKTOP_TDEF_DESKTOP_ADD"),
            "ACTION" => "__ShowDesktopAddDialog()"
        ), */
        /*array(
            "TEXT" => GetMessage("CMDESKTOP_TDEF_DESKTOP_SETTINGS"),
            "TITLE" => GetMessage("CMDESKTOP_TDEF_DESKTOP_SETTINGS"),
            "ACTION" => "__ShowDesktopSettingsDialog()"
        ),
        array(
            "SEPARATOR" => "Y"
        ),*/
        /* array(
            "TEXT" => GetMessage("CMDESKTOP_TDEF_DESKTOP_ALL_SETTINGS"),
            "TITLE" => GetMessage("CMDESKTOP_TDEF_DESKTOP_ALL_SETTINGS"),
            "ACTION" => "__ShowDesktopAllSettingsDialog()"
        ),
        array(
            "SEPARATOR" => "Y"
        ), */
        [
            'TEXT' => GetMessage('CMDESKTOP_TDEF_CLEAR'),
            'TITLE' => GetMessage('CMDESKTOP_TDEF_CLEAR'),
            'ACTION' => "getGadgetHolder('".addslashes($arResult['ID'])."').ClearUserSettingsConfirm()",
        ],
    ];

    $arSettingsButton =
        [
            'TEXT' => GetMessage('CMDESKTOP_TDEF_DESKTOP_SETTINGS_BUTTON'),
            'TITLE' => GetMessage('CMDESKTOP_TDEF_DESKTOP_SETTINGS_BUTTON'),
            'MENU' => $arSettingsMenu,
            'ICON' => 'btn_desktop_settings',
        ];

    $mContext = new CAdminContextMenu([]);
    ?>
	<script type="text/javascript">
		var arGDGroups = <?php echo CUtil::PhpToJSObject($arResult['GROUPS']); ?>;
		new BX.AdminGadget('<?php echo $arResult['ID']; ?>', <?php echo CUtil::PhpToJSObject($allGD); ?>);
	</script>
	<div class="bx-gadgets-header">
		<h1 id="adm-title" class="adm-title" id=""><?php echo GetMessage('ASPRO_ANALYTICS_ORDER_DASHBOARD'); ?></h1>
		<div class="bx-gadgets-buttons"><?php
            $mContext->Button($arGadgetsButton, CHotKeys::getInstance());
    $mContext->Button($arSettingsButton, CHotKeys::getInstance());
    ?></div>
	</div>
<?}?>

<?// gridstack start?>

<?php
// Asset::getInstance()->addJs($this->__folder . "/js/gridstack.js");
// Asset::getInstance()->addJs($this->__folder . "/js/gridstack-all2.js");
Asset::getInstance()->addJs($this->__folder.'/js/gridstack-all3.js');
Asset::getInstance()->addJs($this->__folder.'/js/dashboard.js');

Asset::getInstance()->addCss($this->__folder.'/css/gridstack.css');
Asset::getInstance()->addCss($this->__folder.'/css/gadgets.css');
Asset::getInstance()->addCss($this->__folder.'/css/widget.css');
Asset::getInstance()->addCss($this->__folder.'/css/popup.css');

Asset::getInstance()->addCss('/bitrix/panel/main/admin.css');

Asset::getInstance()->addCss('/bitrix/panel/main/admin-public.css');
Asset::getInstance()->addCss('/bitrix/themes/.default/modules.css');
?>

<div class="grid-stack">
	<?foreach ($arResult['TRANSFORMED_GADGETS'] as $arGadget) { ?>
		<?php
        $gsLayout = [];
	    foreach ($arGadget['LAYOUT'] as $key => $value) {
	        $key = preg_replace_callback('/[A-Z]/', fn ($matches) => '-'.strtolower($matches[0]), $key); // maxW -> max-w
	        $gsLayout[] = 'gs-'.$key.'="'.$value.'"';
	    }
	    ?>
		<div class="grid-stack-item" <?php echo implode(' ', $gsLayout); ?> gs-id="<?php echo $arGadget['ID']; ?>">
			<div class="grid-stack-item-content">
				<?php echo $arGadget['CONTENT']; ?>
			</div>
		</div>
	<?}?>
</div>

<script>
	top.Dashboard = Dashboard; // for admin_settings.php (update)

	new Dashboard('<?php echo $arResult['ID']; ?>', {
        defaultColumns: <?php echo Aspro\Analyticsorder\Dashboard::DEFAULT_COLUMNS; ?>,
        minRow: 1,
		animate: false,
		cellHeight: 100,
		cellHeight: 160,
		// sizeToContent: true,
		// fitToContent : true,
		// removable: true,
		resizable: {
			handles: 'all'
		},
		draggable: {
			handle: '.widget-move-bar',
		},
		// layout: 'move',
		alwaysShowResizeHandle: /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent),
		// alwaysShowResizeHandle: 'mobile',

		// oneColumnSize: 727, // 40px - padding
		columnOpts: {
			breakpoints: [
				{
					w:727,
					c:1
				},
			]
		 },
		// float: true,
		// disableOneColumnMode: true,
		// auto: false,
		url: '<?php echo $this->__folder; ?>/admin_settings.php?lang='+language_id+'&bxpublic=Y&sessid='+bxsessid
      })

	  document.addEventListener('visibilitychange', (e) => {
            if(!document.hidden) Dashboard.getInstance().requestWithColumns(true);
        })
</script>

<?// gridstack end?>
