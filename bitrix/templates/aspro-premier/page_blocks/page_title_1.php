<?//$APPLICATION->SetAdditionalCSS(SITE_TEMPLATE_PATH.'/css/page-title-5.css');?>
<div class="page-top-info">
	<?$APPLICATION->ShowViewContent('side-over-title')?>
	<div class="page-top-wrapper page-top-wrapper--white">
		<section class="page-top maxwidth-theme flexbox gap gap--16 <?TSolution::ShowPageProps('TITLE_CLASS');?> <?TSolution::ShowPageProps('banner_color_class');?>">
			<div class="cowl">
				<?$APPLICATION->ShowViewContent('cowl_buttons')?>
				<div id="navigation">
					<?$APPLICATION->IncludeComponent(
						"bitrix:breadcrumb",
						"main",
						array(
							"START_FROM" => "0",
							"PATH" => "",
							"SITE_ID" => SITE_ID,
							"COMPONENT_TEMPLATE" => "main"
						),
						false
					);?>
				</div>
			</div>
			<!--h1_content-->
			<div class="topic">
				<div class="topic__inner">
					<div class="topic__heading line-height-0">
						<h1 id="pagetitle" class="switcher-title"><?$APPLICATION->ShowTitle(false)?></h1>
						<?$APPLICATION->ShowViewContent('more_text_title');?>
					</div>
				</div>
			</div>
			<!--/h1_content-->
		</section>

		<div class="<?TSolution::ShowPageProps('banner_color_class');?>">
			<?$APPLICATION->ShowViewContent('side-under-title')?>
		</div>
	</div>
</div>
