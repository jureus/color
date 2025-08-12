<?php

define('STOP_STATISTICS', true);
define('BX_SECURITY_SHOW_MESSAGE', true);

require_once $_SERVER['DOCUMENT_ROOT'].'/bitrix/modules/main/include/prolog_admin_before.php';

global $APPLICATION;
global $USER;

use Aspro\Analyticsorder\Dashboard;
use Aspro\Analyticsorder\Widget;
use Bitrix\Main\Loader;
use Bitrix\Main\Localization\Loc;
use Bitrix\Main\Web\Json;

if (!Loader::includeModule('aspro.analyticsorder')) {
    exit;
}
$APPLICATION->RestartBuffer();
$context = Bitrix\Main\Application::getInstance()->getContext();
$request = $context->getRequest();

if (!check_bitrix_sessid() || !$USER->IsAuthorized() || !$request->isPost()) {
    CMain::FinalActions();
}

Loader::includeModule('sale');

Loc::loadMessages($_SERVER['DOCUMENT_ROOT'].'/bitrix/modules/sale/admin/order.php');
Loc::loadMessages($_SERVER['DOCUMENT_ROOT'].'/bitrix/modules/aspro.analyticsorder/lib/filter/general.php');

if (
    !isset($request['save_desktop'])
    && (!isset($request['save_gadget']) || (isset($request['refresh']) && 'Y' == $request['refresh']))
) {
    CUtil::JSPostUnescape();
}

$desktop_page = intval($request['desktop_page'] ?? 0);
$action = $request['action'] ?? '';

if (isset($request['desktop_backurl']) && $request['desktop_backurl'] && 0 === strpos($request['desktop_backurl'], '/')) {
    $desktop_backurl = $request['desktop_backurl'];
} else {
    $desktop_backurl = '';
}

$arPost = $request->getPostList()->getValues();
$gd_ajax = $arPost['gd_ajax'] ?: 'admin_index';

$allOptions = CUserOptions::GetOption('intranet', '~gadgets_'.$gd_ajax, []);
if (!$allOptions) {
    $allOptions = CUserOptions::GetOption('intranet', '~gadgets_'.$gd_ajax, [], 0);
}

if (!Dashboard::isColumnsEqualDefaultColumns($request['columns'])) {
    $gd_ajax .= Dashboard::appendWithColumns($request['columns']);
    if ($allOptionsWithColumns = CUserOptions::GetOption('intranet', '~gadgets_'.$gd_ajax, [])) {
        $allOptions = $allOptionsWithColumns;
    }
}
if (Dashboard::isNotNeedSetOptions($arPost)) {
    $arPost['items'] = [];
    $arPost['reinit'] = 'Y';
}

if ('new' === $action) {
    $arUserOptions = [];
} else {
    // $arUserOptions = $allOptions[$desktop_page] ?? []; // multiple
    $arUserOptions = $allOptions ?? [];
}

if (isset($arPost['type']) && 'desktop' == $arPost['type']) {
    if (
        !isset($arUserOptions['COLS'])
        || $arUserOptions['COLS'] <= 0
        || $arUserOptions['COLS'] >= 10
    ) {
        $cols_count = 2;
    } else {
        $cols_count = $arUserOptions['COLS'];
    }

    $desktop_name = $arUserOptions['NAME'] ?? '';

    if (isset($arUserOptions['arCOLUMN_WIDTH']) && is_array($arUserOptions['arCOLUMN_WIDTH'])) {
        for ($i = 0; $i < count($arUserOptions['arCOLUMN_WIDTH']); ++$i) {
            $arCOLUMN_WIDTH[$i] = $arUserOptions['arCOLUMN_WIDTH'][$i];
        }
    } else {
        $arCOLUMN_WIDTH = ['50%', '50%'];
    }

    if (isset($request['save_desktop'])) {
        unset($arPost['save_desktop']);

        $arUserOptions['COLS'] = intval($request['SETTINGS_COLUMNS']);
        $arUserOptions['NAME'] = trim($request['SETTINGS_NAME']);

        for ($i = 0; $i < $arUserOptions['COLS']; ++$i) {
            $arUserOptions['arCOLUMN_WIDTH'][$i] = ${'SETTINGS_COLUMN_WIDTH_'.$i};
        }

        if ('new' === $action) {
            $desktop_page = count($allOptions);
        }

        if ('delete' === $action) {
            unset($allOptions[$desktop_page]);
            $arTmp = [];
            foreach ($allOptions as $arDesktop) {
                $arTmp[] = $arDesktop;
            }
            $allOptions = $arTmp;
        } else {
            // $allOptions[$desktop_page] = $arUserOptions; // multiple
            $allOptions = $arUserOptions;
        }

        CUserOptions::SetOption('intranet', '~gadgets_'.$gd_ajax, $allOptions); ?>

		<script type="text/javascript">
			<?php
            if ('new' === $action) {
                ?>
				top.BX.closeWait();
				top.BX.WindowManager.Get().AllowClose();
				top.BX.WindowManager.Get().Close();
				top.location.href = '<?php echo htmlspecialcharsbx(CUtil::JSEscape($desktop_backurl)).(false === strpos($desktop_backurl, '?') ? '?' : '&').'dt_page='.$desktop_page; ?>';
			<?php
            } else {
                ?>
				top.BX.closeWait();
				top.BX.WindowManager.Get().AllowClose();
				top.BX.WindowManager.Get().Close();
				top.BX.reload();
			<?php
            }
        ?>
		</script>

		<?CMain::FinalActions();
    } else {
        $GLOBALS['APPLICATION']->SetTitle(GetMessage('CMDESKTOP_ADMIN_SETTINGS_DIALOG_TITLE'));
        require $_SERVER['DOCUMENT_ROOT'].'/bitrix/modules/main/include/prolog_admin_after.php';

        ?>
		<script type="text/javascript">
			BX.ready(function() {
				if (BX('SETTINGS_COLUMNS')) {
					BX.bind(BX('SETTINGS_COLUMNS'), 'keyup', BX.adminPanel.recalcDesktopSettingsDialog);
					BX.bind(BX('SETTINGS_COLUMNS'), 'blur', BX.adminPanel.recalcDesktopSettingsDialog);
				}
				current_col_count = <?php echo htmlspecialcharsbx($cols_count); ?>;
			});
		</script>
		<div class="bx-core-dialog-content">
			<form method="POST" name="frm_desktop_settings" id="frm_desktop_settings" action="<?php echo $APPLICATION->GetCurPageParam(); ?>" enctype="multipart/form-data">
				<?php echo bitrix_sessid_post(); ?>
				<input type="hidden" name="type" value="desktop">
				<input type="hidden" name="desktop_page" value="<?php echo $desktop_page; ?>">
				<input type="hidden" name="gd_ajax" value="<?php echo $gd_ajax; ?>">
				<input type="hidden" name="action" value="<?php echo htmlspecialcharsbx($action); ?>">
				<input type="hidden" name="desktop_backurl" value="<?php echo htmlspecialcharsbx(CUtil::JSEscape($desktop_backurl)); ?>">
				<input type="hidden" name="save_desktop" value="Y">
				<table class="edit-table" width="100%">
					<tbody>
						<tr>
							<td width="40%"><?php echo GetMessage('CMDESKTOP_ADMIN_DESKTOP_NAME'); ?></td>
							<td width="60%"><input type="text" size="40" maxlength="100" id="SETTINGS_NAME" name="SETTINGS_NAME" value="<?php echo htmlspecialcharsbx($desktop_name); ?>"></td>
						</tr>
						<tr>
							<td width="40%"><?php echo GetMessage('CMDESKTOP_ADMIN_COLUMNS'); ?></td>
							<td width="60%"><input type="text" size="2" maxlength="1" id="SETTINGS_COLUMNS" name="SETTINGS_COLUMNS" value="<?php echo htmlspecialcharsbx($cols_count); ?>"></td>
						</tr>
						<?php
                        for ($i = 0; $i < $cols_count; ++$i) {
                            ?>
							<tr class="bx-gd-admin-settings-col">
								<td width="40%"><?php echo GetMessage('CMDESKTOP_ADMIN_COLUMN_WIDTH').($i + 1); ?></td>
								<td width="60%"><input type="text" size="5" maxlength="6" id="SETTINGS_COLUMN_WIDTH_<?php echo $i; ?>" name="SETTINGS_COLUMN_WIDTH_<?php echo $i; ?>" value="<?php echo htmlspecialcharsbx($arCOLUMN_WIDTH[$i]); ?>"></td>
							</tr>
						<?php
                        }
        ?>
				</table>
			</form>
		</div>
		<?require $_SERVER['DOCUMENT_ROOT'].'/bitrix/modules/main/include/epilog_admin.php';
    }
} elseif (isset($arPost['type']) && 'gadget' === $arPost['type']) {
    $arParams = [
        'ID' => $arPost['gd_ajax'],
    ];
    $gdid = $arPost['gid'] ?? '';

    $items = $arPost['items'] ? Json::decode($arPost['items']) : [];

    if ($items) {
        $gdid = $items[0]['gid'];
    }

    $gdid = preg_replace('/[^a-z0-9@_]/i', '', $gdid);
    $p = mb_strpos($gdid, '@');

    if (false !== $p) {
        $gadget_id = mb_substr($gdid, 0, $p);
        $arGadget = Widget::GetById($gadget_id, true);

        if ($arGadget) {
            if ($arPost['info']) {
                $arGadget['RND'] = rand();
                $arGadget['ID'] .= '@'.$arGadget['RND'];

                $arGadget['CONTENT'] = Widget::GetContent($arGadget, $arParams);

                echo Json::encode($arGadget);

                return;
            } elseif ($arPost['actual']) {
                $arParams['ID'] = $gd_ajax;
                $arParams['ONLY_CONTENT'] = true;

                $arGadget = Widget::GetById($gadget_id, true);
                $arGadget['SETTINGS'] = Widget::getSettings($gdid, $arParams);
                if (
                    array_key_exists('TITLE_STD', $arGadget['SETTINGS'])
                    && '' != $arGadget['SETTINGS']['TITLE_STD']
                ) {
                    $arGadget['TITLE'] = htmlspecialcharsbx($arGadget['SETTINGS']['TITLE_STD']);
                }
                $arGadget['ID'] = $gdid;
                $arParams['ID'] = $arPost['gd_ajax'];
                $arGadget['CONTENT'] = Widget::GetContent($arGadget, $arParams);

                echo Json::encode($arGadget);

                return;
            } else {
                if (isset($request['save_gadget']) && (!isset($request['refresh']) || 'Y' != $request['refresh'])) {
                    $isNeedReload = false;

                    if ('removed' === $arPost['action']) {
                        foreach ($arUserOptions['GADGETS'] as $key => $gadget) {
                            foreach ($items as $item) {
                                if ($key === $item['gid']) {
                                    unset($arUserOptions['GADGETS'][$key]);
                                    CUserOptions::DeleteOption('filter', 'tbl_sale_order_'.Widget::normalizeId($gdid).'_filter');
                                }
                            }
                        }
                    } elseif ($items) {
                        foreach ($items as $item) {
                            $arLayout = [];
                            foreach ($item['layout'] as $key => $value) {
                                $arLayout[$key] = $value;
                            }
                            $arUserOptions['GADGETS'][$item['gid']]['USERDATA'] = $arLayout;
                        }
                    } else {
                        $arSettings = [];
                        foreach ($arPost as $key => $value) {
                            if (0 !== mb_strpos($key, 'GP_')) {
                                continue;
                            }

                            $key = mb_substr($key, 3);
                            $arSettings[$key] = $value;
                        }

                        $arUserOptions['GADGETS'][$gdid]['SETTINGS'] = $arSettings;
                        $isNeedReload = true;
                    }
                    if ($arUserOptions['GADGETS'][$gdid]) {
                        $arUserOptions['GADGETS'][$gdid]['COLUMN'] = $arUserOptions['GADGETS'][$gdid]['ROW'] = 0;
                    }
                    // $allOptions[$desktop_page] = $arUserOptions; // multiple

                    CUserOptions::SetOption('intranet', '~gadgets_'.$gd_ajax, $arUserOptions);

                    // send statistics
                    if(\Aspro\Analyticsorder\GS::isEnabled()){
                        if(\Aspro\Analyticsorder\GS::register()){
                            \Aspro\Analyticsorder\GS::sendData(
                                \Aspro\Analyticsorder\GS::mkData(array('sites', 'options'))
                            );
                        }
                    }
                    ?>
					<?php if ($isNeedReload) { ?>
						<?php
                        /*$arGadget = Widget::GetById($gadget_id, true);
                        $arGadget["SETTINGS"] = Widget::getSettings($gdid, $arParams);
                        if (
                            array_key_exists("TITLE_STD", $arGadget["SETTINGS"])
                            && $arGadget["SETTINGS"]["TITLE_STD"] <> ''
                        ) {
                            $arGadget["TITLE"] = htmlspecialcharsbx($arGadget["SETTINGS"]["TITLE_STD"]);
                        }
                        $arGadget["ID"] = $gdid;
                        $arGadget["CONTENT"] = Widget::GetContent($arGadget, $arParams);
                        */
					    ?>
						<script type="text/javascript">
							top.BX.closeWait();
							top.BX.WindowManager.Get().AllowClose();
							top.BX.WindowManager.Get().Close();
							// top.BX.reload();

							top.Dashboard.getInstance().updateWidget('<?php echo $gdid; ?>')
						</script>
					<?php } ?>
					<?php
                    // CMain::FinalActions();
                    echo Json::encode($arUserOptions);
                } else {
                    $arGadgetParams = $arGadget['USER_PARAMETERS'];

                    if (
                        isset($arUserOptions['GADGETS'][$gdid]['SETTINGS'])
                        && is_array($arUserOptions['GADGETS'][$gdid]['SETTINGS'])
                    ) {
                        foreach ($arUserOptions['GADGETS'][$gdid]['SETTINGS'] as $p => $v) {
                            if (is_set($arGadgetParams, $p)) {
                                $arGadgetParams[$p]['VALUE'] = $v;
                            }
                        }
                    }

                    $arFormGadgetParams = $arGadgetParams;

                    if (isset($request['refresh']) && 'Y' == $request['refresh']) {
                        foreach ($request as $key => $value) {
                            if (0 === mb_strpos($key, 'GP_')) {
                                $arFormGadgetParams[mb_substr($key, 3)]['VALUE'] = $value;
                            }
                        }
                    }

                    $arGadget = Widget::GetById($gadget_id, true, $arFormGadgetParams);
                    $arGadgetParams = $arGadget['USER_PARAMETERS'];

                    if (
                        isset($arUserOptions['GADGETS'][$gdid]['SETTINGS'])
                        && is_array($arUserOptions['GADGETS'][$gdid]['SETTINGS'])
                    ) {
                        foreach ($arUserOptions['GADGETS'][$gdid]['SETTINGS'] as $p => $v) {
                            if (is_set($arGadgetParams, $p) && !array_key_exists('GP_'.$p, $arPost)) {
                                $arGadgetParams[$p]['VALUE'] = $v;
                            }
                        }
                    }?>
					<div class="bx-core-dialog-content">
                        <?php if ($arGadget['DESCRIPTION']) { ?>
                            <div class="adm-info-message-wrap"><div class="adm-info-message"><?php echo $arGadget['DESCRIPTION']; ?></div></div>
                        <?}?>
						<form method="POST" name="find_form" id="find_form" action="<?php echo $APPLICATION->GetCurPageParam('', ['refresh']); ?>" enctype="multipart/form-data">
							<?php echo bitrix_sessid_post(); ?>
							<input type="hidden" name="type" value="gadget">
							<input type="hidden" name="desktop_page" value="<?php echo $desktop_page; ?>">
							<input type="hidden" name="gd_ajax" value="<?php echo $arParams['ID']; ?>">
							<input type="hidden" name="columns" value="<?php echo $request['columns']; ?>">
							<input type="hidden" name="save_gadget" value="Y">
							<input type="hidden" name="gid" value="<?php echo htmlspecialcharsbx($gdid); ?>">
							<table class="edit-table" width="100%">
								<tbody>
									<?foreach ($arGadgetParams as $param_id => $arGadgetParam) {?>
										<tr class="bx-gd-admin-settings-col">
											<?if (!$arGadgetParam['HIDE_NAME']) { ?>
												<td width="40%"><?php echo $arGadgetParam['NAME']; ?></td>
												<td width="60%">
											<?} else { ?>
												<td colspan="2">
											<?}?>
												<?if ('CUSTOM' !== $arGadgetParam['TYPE']) { ?>
													<?$input_id = $param_id;

												    if ('STRING' == $arGadgetParam['TYPE']) {
												        if (isset($request['refresh']) && 'Y' == $request['refresh'] && '' != $request['GP_'.$input_id]) {
												            $val_tmp = $request['GP_'.$input_id];
												        } elseif (isset($arGadgetParam['VALUE']) && '' != $arGadgetParam['VALUE']) {
												            $val_tmp = $arGadgetParam['VALUE'];
												        } else {
												            $val_tmp = $arGadgetParam['DEFAULT'];
												        }?>
														<input type="text" name="GP_<?php echo $input_id; ?>" size="40" value="<?php echo htmlspecialcharsbx($val_tmp); ?>"><?php
												    } elseif ('LIST' == $arGadgetParam['TYPE']) {
												        if ('Y' == $arGadgetParam['MULTIPLE']) {
												            if (isset($request['refresh']) && 'Y' == $request['refresh'] && is_array($request['GP_'.$input_id])) {
												                $val_tmp = $request['GP_'.$input_id];
												            } elseif (isset($arGadgetParam['VALUE']) && is_array($arGadgetParam['VALUE'])) {
												                $val_tmp = $arGadgetParam['VALUE'];
												            } elseif (isset($arGadgetParam['DEFAULT']) && is_array($arGadgetParam['DEFAULT'])) {
												                $val_tmp = $arGadgetParam['DEFAULT'];
												            } else {
												                $val_tmp = [];
												            }
												        } else {
												            if (isset($request['refresh']) && 'Y' == $request['refresh'] && '' != $request['GP_'.$input_id]) {
												                $val_tmp = $request['GP_'.$input_id];
												            } elseif (isset($arGadgetParam['VALUE']) && '' != $arGadgetParam['VALUE']) {
												                $val_tmp = $arGadgetParam['VALUE'];
												            } elseif (isset($arGadgetParam['DEFAULT']) && '' != $arGadgetParam['DEFAULT']) {
												                $val_tmp = $arGadgetParam['DEFAULT'];
												            }
												        }
												        ?>
														<select style="width:100%" name="GP_<?php echo $input_id; ?><?php echo 'Y' == $arGadgetParam['MULTIPLE'] ? '[]' : ''; ?>" <?php echo 'Y' == $arGadgetParam['MULTIPLE'] ? ' multiple="multiple"' : ''; ?><?php if (isset($arGadgetParam['REFRESH']) && 'Y' == $arGadgetParam['REFRESH']) { ?> onchange="BX.WindowManager.Get().PostParameters('refresh=Y')" <?php } ?>>
															<?foreach ($arGadgetParam['VALUES'] as $key => $value) {
															    $is_selected = '';
															    if (is_array($val_tmp)) {
															        if ('Y' == $arGadgetParam['MULTIPLE'] && in_array($key, $val_tmp)) {
															            $is_selected = ' selected';
															        }
															    } else {
															        $is_selected = ($val_tmp == $key ? ' selected' : '');
															    }
															    ?><option value="<?php echo $key; ?>" <?php echo $is_selected; ?>><?php echo $value; ?></option><?php
															}?>
														</select>
													<?} elseif ('CHECKBOX' == $arGadgetParam['TYPE']) {
													    if ('Y' == $request['refresh'] && '' != $request['GP_'.$input_id]) {
													        $val_tmp = $request['GP_'.$input_id];
													    } elseif ('' != $arGadgetParam['VALUE']) {
													        $val_tmp = $arGadgetParam['VALUE'];
													    } else {
													        $val_tmp = $arGadgetParam['DEFAULT'];
													    }
													    ?>
														<input type="checkbox" name="GP_<?php echo $input_id; ?>" value="Y" <?php echo 'Y' == $val_tmp ? ' checked' : ''; ?><?php if ('Y' == $arGadgetParam['REFRESH']) { ?> onchange="BX.WindowManager.Get().PostParameters('refresh=Y')" <?php } ?>>
													<?}?>
												<?} else { ?>
													<?include_once 'params/'.strtolower($arGadgetParam['USER_TYPE']).'.php'; ?>
												<?}?>
											</td>
										</tr>
									<?}?>
								</tbody>
							</table>
						</form>
						<script type="text/javascript">
							top.BX.WindowManager.Get().SetButtons([top.BX.WindowManager.Get().btnSave, top.BX.WindowManager.Get().btnCancel]);
						</script>
					</div>
				<?}
                }
        }
    } elseif ('Y' === $arPost['reinit'] && $arUserOptions) {
        foreach ($arUserOptions['GADGETS'] as $key => $arGadget) {
            $arUserData = [];
            foreach ($arGadget['USERDATA'] as $dataKey => $arData) {
                $dataKey = preg_replace_callback('/-([a-z])/', fn ($matches) => strtoupper($matches[1]), $dataKey); // max-w -> maxW
                $arUserData[$dataKey] = $arData;
            }
            // fix empty gs-x & gs-y
            if (!isset($arUserData['x'])) {
                $arUserData['x'] = 0;
            }
            if (!isset($arUserData['y'])) {
                $arUserData['y'] = 0;
            }

            $arUserOptions['GADGETS'][$key]['USERDATA'] = $arUserData;

            $gadget_id = mb_substr($key, 0, mb_strpos($key, '@'));
            $arGadgetTmp = Widget::GetById($gadget_id, true);
            if ($arGadget['SETTINGS']['TITLE_STD']) {
                $arGadgetTmp['TITLE'] = htmlspecialcharsbx($arGadget['SETTINGS']['TITLE_STD']);
            }
            $arGadgetTmp['SETTINGS'] = $arGadget['SETTINGS'];
            $arGadgetTmp['ID'] = $key;
            $arUserOptions['GADGETS'][$key]['CONTENT'] = Widget::GetContent($arGadgetTmp, $arParams);
        }
        $arUserOptions['reinit'] = true;

        echo Json::encode($arUserOptions);
    } else {
        echo Json::encode($arPost);
    }
}

CMain::FinalActions();
