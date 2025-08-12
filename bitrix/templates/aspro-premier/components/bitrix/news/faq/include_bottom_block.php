<?php
use \Bitrix\Main\Localization\Loc;
?>
<div class="rounded-x order-block__wrapper bordered mt mt--40 p p--32">
	<div class="order-info-block">
		<div class="line-block line-block--gap line-block--gap-40 line-block--align-normal">
			<div class="line-block__item flex-1">
				<? 
				$APPLICATION->IncludeComponent('bitrix:main.include', '', ['AREA_FILE_SHOW' => 'file', 'PATH' => SITE_DIR . 'include/ask_question_faq.php', 'EDIT_TEMPLATE' => '']);
				?>
			</div>
			<div class="line-block__item order-info-btns">
				<div class="line-block line-block--gap line-block--gap-12 line-block--align-normal">
					<div class="line-block__item">
						<button class="btn btn-default btn-lg animate-load" data-event="jqm"
							data-param-id="<?= \TSolution::getFormID("aspro_premier_question"); ?>"
							data-name="question">
							<span><?=htmlspecialcharsbx(TSolution::GetFrontParametrValue('EXPRESSION_FOR_ASK_QUESTION'))?></span>
						</button>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>