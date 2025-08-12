<?php

namespace Aspro\Premier\Scheme;

use Bitrix\Main\IO;
use CPremierRegionality as Regionality;

class Organization
{
    use Traits\Common;

    protected string $address = '';
    protected string $phone = '';
    protected string $email = '';
    protected string $image = '';
    protected string $siteName = 's1';

    protected array $arRegion = [];

    protected static ?Organization $instance = null;

    protected function __construct()
    {
        $this->prepareFields();
    }

    public static function getInstance(): Organization
    {
        if (!static::$instance) {
            static::$instance = new static();
        }

        return static::$instance;
    }

    public function show(string $itemProp = '')
    {
        ?>
        <div <?=$itemProp ? 'itemprop="'.$itemProp.'"' : '';?> itemscope itemtype="http://schema.org/Organization" hidden>
            <meta itemprop="name" content="<?=$this->siteName;?>">
            <div itemprop="address" itemscope itemtype="http://schema.org/PostalAddress">
                <meta itemprop="streetAddress" content="<?=$this->address;?>">
            </div>
            <meta itemprop="telephone" content="<?=$this->phone;?>">
            <meta itemprop="email" content="<?=$this->email;?>">
            <link itemprop="url" href="<?=$this->getSiteURL();?>">
            <?if ($this->image):?>
                <meta itemprop="image" content="<?=$this->image;?>">
            <?endif;?>
        </div>
        <?php
    }

    protected function prepareFields()
    {
        $this->setSiteName();
        $this->setAddress();
        $this->setPhone();
        $this->setEmail();
        $this->setImage();
    }

    protected function setSiteName()
    {
        $arSite = \CSite::GetByID(SITE_ID)->Fetch();
        if (is_array($arSite) && array_key_exists('NAME', $arSite)) {
            $this->siteName = $arSite['NAME'];
        }
    }

    protected function setAddress()
    {
        $arRegion = Regionality::getCurrentRegion();
        if ($arRegion) {
            $this->address = strip_tags($arRegion['PROPERTY_ADDRESS_VALUE']['TEXT'] ?? '');
        } elseif (IO\File::isFileExists($_SERVER['DOCUMENT_ROOT'].SITE_DIR.'include/contacts-site-address.php')) {
            $this->address = strip_tags(IO\File::getFileContents($_SERVER['DOCUMENT_ROOT'].SITE_DIR.'include/contacts-site-address.php'));
        }
    }

    protected function setPhone()
    {
        $arRegion = Regionality::getCurrentRegion();
        if ($arRegion) {
            if (is_array($arRegion['PHONES'])) {
                $this->phone = implode(', ', array_column($arRegion['PHONES'], 'PHONE'));
            }
        } elseif (IO\File::isFileExists($_SERVER['DOCUMENT_ROOT'].SITE_DIR.'include/contacts-site-phone-one.php')) {
            $this->phone = strip_tags(IO\File::getFileContents($_SERVER['DOCUMENT_ROOT'].SITE_DIR.'include/contacts-site-phone-one.php'));
        }
    }

    protected function setEmail()
    {
        $arRegion = Regionality::getCurrentRegion();
        if ($arRegion) {
            $this->email = $arRegion['PROPERTY_EMAIL_VALUE']['0'] ?? '';
        } elseif (IO\File::isFileExists($_SERVER['DOCUMENT_ROOT'].SITE_DIR.'include/contacts-site-email.php')) {
            $this->email = strip_tags(IO\File::getFileContents($_SERVER['DOCUMENT_ROOT'].SITE_DIR.'include/contacts-site-email.php'));
        }
    }

    protected function setImage()
    {
        if (IO\File::isFileExists($_SERVER['DOCUMENT_ROOT'].SITE_DIR.'include/contacts-site-image.php')) {
            ob_start();
            include $_SERVER['DOCUMENT_ROOT'].SITE_DIR.'include/contacts-site-image.php';
            $imageFile = ob_get_clean();

            if (stristr($imageFile, 'src=')) {
                $matches = [];
                preg_match("/(.*)src=[\"'](.+?)[\"'](.*)/s", $imageFile, $matches);
                if ($matches[2]) {
                    $this->image = $matches[2];

                    if (strpos($this->image, '/') === 0) {
                        $this->image = $this->getSiteURL().$this->image;
                    }
                }
                unset($matches);
            }
        }
    }
}
