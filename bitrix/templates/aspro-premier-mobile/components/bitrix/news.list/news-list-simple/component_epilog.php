<?php
if (!$templateData['ITEMS']) {
	$GLOBALS['APPLICATION']->SetPageProperty('BLOCK_NEWS', 'hidden');
}

TSolution\Extensions::init(['ui-card']);