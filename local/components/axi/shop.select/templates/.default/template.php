<?php

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
	die();
}
/**
 * @var array $arParams
 * @var array $arResult
 * @global CMain $APPLICATION
 * @global CUser $USER
 * @global CDatabase $DB
 * @var CBitrixComponentTemplate $this
 * @var string $templateName
 * @var string $templateFile
 * @var string $templateFolder
 * @var string $componentPath
 * @var CBitrixComponent $component
 */

$this->setFrameMode(true);
?>
<section class="form__content">
	<ul class="modal-shops__list">
		<?php foreach ($arResult["STORES"] as $arDisctrict): ?>
			<?php if (!empty($arDisctrict["STORES"])): ?>
				<?php foreach ($arDisctrict["STORES"] as $arStore): ?>
					<li class="modal-shops__list__item <?= $arStore['ACTIVITY_CSS_CLASS'] ?> <?= $arStore['CURRENT_CSS_CLASS'] ?>">
						<span
								data-store-id="<?= $arStore["STORE_ID"] ?>"
								onclick="Geo.setStore(event, this)"
						>
							<?php if (!empty($arDisctrict["NAME"])): ?>
								<?= $arDisctrict["NAME"] ?> —
							<?php endif; ?>
							<?= $arStore["NAME"] ?>
						</span>
						<?php if (!empty($arStore['ACTIVITY_CSS_CLASS'])): ?>
							<span class="disabled-store">Онлайн-заказ сейчас недоступен</span>
						<?php endif; ?>
					</li>
				<?php endforeach; ?>
			<?php endif; ?>
		<?php endforeach; ?>
	</ul>
</section>
