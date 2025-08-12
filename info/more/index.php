
<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetTitle("Возможности");
?>
<p>В решении поддерживается множество UI элементов, которые Вы с легкостью можете использовать для развития сайта и добавления нового функционала.</p>
<div class="row"> 						
	<div class="col-md-3 col-sm-6 col-xs-12"> 							
		<div class="more_wrapper">
			<a href="<?=SITE_DIR?>info/more/typograpy/" class="bordered shadow-no-border-hovered outer-rounded-x no-decoration"  data-toggle="tooltip" title="" data-original-title="Можно использовать Tooltip!">
				<?=TSolution::showSpriteIconSvg(SITE_TEMPLATE_PATH.'/images/svg/more_info.svg#decoration', 'fill-theme svg-inline-more_icon');?>
				<div class="title">
					Оформление
				</div>
			</a>
		</div>
	</div>
	<div class="col-md-3 col-sm-6 col-xs-12"> 
		<div class="more_wrapper">
			<a href="<?=SITE_DIR?>info/more/buttons/" class="bordered shadow-no-border-hovered outer-rounded-x no-decoration"  data-toggle="tooltip" title="" data-original-title="Можно использовать Tooltip!">
				<?=TSolution::showSpriteIconSvg(SITE_TEMPLATE_PATH.'/images/svg/more_info.svg#buttons', 'fill-theme svg-inline-more_icon');?>
				<div class="title">
					Кнопки
				</div>
			</a>
		</div>							
	</div>
	<div class="col-md-3 col-sm-6 col-xs-12"> 
		<div class="more_wrapper">
			<a href="<?=SITE_DIR?>info/more/icons/" class="bordered shadow-no-border-hovered outer-rounded-x no-decoration"  data-toggle="tooltip" title="" data-original-title="Можно использовать Tooltip!">
				<?=TSolution::showSpriteIconSvg(SITE_TEMPLATE_PATH.'/images/svg/more_info.svg#icons', 'fill-theme svg-inline-more_icon');?>
				<div class="title">
					Иконки
				</div>
			</a>
		</div>								
	</div>
	<div class="col-md-3 col-sm-6 col-xs-12"> 
		<div class="more_wrapper">
			<a href="<?=SITE_DIR?>info/more/elements/" class="bordered shadow-no-border-hovered outer-rounded-x no-decoration"  data-toggle="tooltip" title="" data-original-title="Можно использовать Tooltip!">
				<?=TSolution::showSpriteIconSvg(SITE_TEMPLATE_PATH.'/images/svg/more_info.svg#elements', 'fill-theme svg-inline-more_icon');?>
				<div class="title">
					Элементы
				</div>
			</a>
		</div>								
	</div>
</div>
<br>
<h4>Другие решения компании Аспро</h4>
<p>IT-компания Аспро разрабатывает готовые сайты на 1С-Битрикс и облачные SaaS-системы для малого и среднего бизнеса. Команда помогает запускать интернет-магазины, организовать командную работу, контролировать финансы и продвигаться в интернете.</p>

<div class="row">					
	<div class="col-md-6 col-sm-6 col-xs-12">							
		<div><b>Готовые сайты на 1С-Битрикс</b></div><br>
		<ul>
			<li><a href="<?=SITE_DIR?>info/more/ecommerce/">Интернет-магазины</a></li>
			<li><a href="<?=SITE_DIR?>info/more/corp/">Корпоративные сайты</a></li>
			<li><a href="<?=SITE_DIR?>info/more/themes/">Сайты по тематикам</a></li>
		</ul>

		<div><b>Решения</b></div><br>
		<ul>
			<li><a href="<?=SITE_DIR?>info/more/dev/">Разработка сайтов</a></li>
			<li><a href="<?=SITE_DIR?>info/more/licenses/">Лицензии 1С-Битрикс</a></li>
			<li><a href="<?=SITE_DIR?>info/more/1c/">Интеграция сайта с 1С</a></li>
			<li><a href="<?=SITE_DIR?>info/more/seo/">Оптимизация и продвижение</a></li>			
			<li><a href="<?=SITE_DIR?>info/more/support/">Поддержка и сопровождение</a></li>			
		</ul>
	</div>
	<div class="col-md-6 col-sm-6 col-xs-12"> 	 							
		<div><b>Облачные продукты</b></div><br>
		<ul>
			<li><a href="<?=SITE_DIR?>info/more/cloud/">Аспро.Cloud</a></li>
			<li><a href="<?=SITE_DIR?>info/more/agile/">Аспро.Agile</a></li>
			<li><a href="<?=SITE_DIR?>info/more/link/">Аспро.Link</a></li>
			<li><a href="<?=SITE_DIR?>info/more/hr/">Аспро.HR</a></li>
			<li><a href="<?=SITE_DIR?>info/more/sklad/">Аспро.Склад</a></li>
			<li><a href="<?=SITE_DIR?>info/more/fin/">Аспро.Финансы</a></li>
			<li><a href="<?=SITE_DIR?>info/more/kb/">Аспро.Знания</a></li>
			<li><a href="<?=SITE_DIR?>info/more/edu/">Аспро.Обучение</a></li>
			<li><a href="<?=SITE_DIR?>info/more/projects/">Аспро.Проекты</a></li>
			<li><a href="<?=SITE_DIR?>info/more/crm/">Аспро.CRM</a></li>
			<li><a href="<?=SITE_DIR?>info/more/acts/">Аспро.Счета и акты</a></li>
		</ul>
	</div>
</div><?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>