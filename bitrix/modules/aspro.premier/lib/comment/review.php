<?php

namespace Aspro\Premier\Comment;

use Bitrix\Main\Application;
use Bitrix\Main\Loader;
use CPremier as Solution;

class Review
{
    protected static function getReviews(): array
    {
        global $BLOG_DATA;

        $arPosts = [];
        if ($BLOG_DATA['COMMENT_ID'] && Loader::includeModule('blog')) {
            $SORT = ['DATE_PUBLISH' => 'DESC', 'NAME' => 'ASC'];
            $arFilter = [
                'BLOG_ID' => $BLOG_DATA['BLOG_DATA']['BLOG_ID'],
                'POST_ID' => $BLOG_DATA['COMMENT_ID'],
                '!PUBLISH_STATUS' => 'K',
                'PARENT_ID' => '0',
            ];
            $dbPosts = \CBlogComment::GetList(
                $SORT,
                $arFilter,
                false,
                ['nTopCount' => 4],
                ['POST_TEXT', 'AUTHOR_NAME', 'AUTHOR_ID', 'AUTHOR_EMAIL', 'USER_LOGIN', 'USER_EMAIL', 'USER_NAME', 'USER_LAST_NAME', 'DATE_CREATE', 'UF_ASPRO_COM_RATING']
            );

            while ($arPost = $dbPosts->GetNext()) {
                $arPost['AUTHOR_NAME'] = static::getAuthorName($arPost);
                $arPosts[] = $arPost;
            }
        }

        return $arPosts;
    }

    public static function getArraySchema(string $itemName, int $totalPosts, float $ratingValue): array
    {
        $schema = [
            'review' => [],
        ];
        $arPosts = static::getReviews();

        foreach ($arPosts as $post) {
            $review = [
                '@type' => 'Review',
                'author' => [
                    '@type' => 'Person',
                    'name' => $post['AUTHOR_NAME'],
                ],
                'datePublished' => FormatDate('o-m-d', MakeTimeStamp($post['DATE_CREATE'])),
            ];

            $arStructPost = static::getStructuredPostText($post['POST_TEXT']);
            if ($arStructPost) {
                $hasSingleComment = count($arStructPost) === 1;

                foreach ($arStructPost as $type => $text) {
                    $itemprop = $hasSingleComment
                        ? 'reviewBody'
                        : match ($type) {
                            'virtues' => 'positiveNotes',
                            'limitations' => 'negativeNotes',
                            default => 'reviewBody',
                        };

                    if ($itemprop === 'reviewBody') {
                        $review[$itemprop] = $text;
                    } else {
                        $review[$itemprop] = [
                            '@type' => 'ItemList',
                            'itemListElement' => [
                                '@type' => 'ListItem',
                                'position' => '1',
                                'name' => $text
                            ],
                        ];
                    }
                }
            }

            $schema['aggregateRating'] = [
                '@type' => 'AggregateRating',
                'bestRating' => 5,
                'reviewCount' => $totalPosts,
                'ratingValue' => $ratingValue,
            ];

            $schema['review'][] = $review;
        }

        return $schema;
    }

    public static function showMicrodata(string $name): void
    {
        $arPosts = static::getReviews();

        if ($arPosts) {
            $ratingValue = $totalPosts = 0;
            foreach ($arPosts as $arPost) {
                $totalPosts++;
                if (!empty($arPost['UF_ASPRO_COM_RATING'])) {
                    $ratingValue += (int)$arPost['UF_ASPRO_COM_RATING'];
                }
                ?>
                <div itemprop="review" itemscope itemtype="http://schema.org/Review" hidden>
                    <meta itemprop="name" content="<?=strip_tags($name);?>">
                    <span itemprop="author" itemscope itemtype="https://schema.org/Person">
                        <meta itemprop="name" content="<?=$arPost['AUTHOR_NAME'];?>">
                    </span>
                    <meta itemprop="datePublished" content="<?=FormatDate('o-m-d', MakeTimeStamp($arPost['DATE_CREATE']));?>">
                    <span itemprop="itemReviewed" itemscope itemtype="http://schema.org/Thing">
                        <meta itemprop="name" content="<?=strip_tags($name);?>" />
                    </span>

                    <?php
                    $arStructPost = static::getStructuredPostText($arPost['POST_TEXT']);
                    if ($arStructPost) {
                        $hasSingleComment = count($arStructPost);

                        foreach ($arStructPost as $type => $text) {
                            $itemprop = $hasSingleComment
                                ? 'comment'
                                : match ($type) {
                                    'virtues' => 'positiveNotes',
                                    'limitations' => 'negativeNotes',
                                    default => 'reviewBody',
                                };
                            if ($type === 'comment') {
                                ?>
                                <div itemprop="<?=$itemprop;?>"><?=$text;?></div>
                                <?php
                            } else {
                                ?>
                                <div itemprop="<?=$itemprop;?>" itemtype="https://schema.org/ItemList" itemscope>
                                    <div itemprop="itemListElement" itemtype="https://schema.org/ListItem" itemscope>
                                        <meta itemprop="position" content="1">
                                        <meta itemprop="name" content="<?=$text;?>">
                                    </div>
                                </div>
                                <?php
                            }
                        }
                    }
                    ?>
                </div>
                <?php
            }
            ?>
            <div itemprop="aggregateRating" itemtype="https://schema.org/AggregateRating" itemscope hidden>
                <meta itemprop="reviewCount" content="<?=$totalPosts;?>">
                <meta itemprop="ratingValue" content="<?=($ratingValue / $totalPosts);?>">
            </div>
            <?php
        }
    }

    protected static function getAuthorName(array $arPost): string
    {
        if (!empty($arPost['AUTHOR_NAME'])) {
            return (string)$arPost['AUTHOR_NAME'];
        }

        $name = trim(($arPost['USER_NAME'] ?? '').' '.($arPost['USER_LAST_NAME'] ?? ''));
        if ($name) {
            return $name;
        }

        foreach (['AUTHOR_EMAIL', 'USER_EMAIL', 'USER_LOGIN'] as $field) {
            if (!empty($arPost[$field])) {
                return (string)$arPost[$field];
            }
        }

        return '';
    }

    protected static function getStructuredPostText(string $text): array
    {
        $lines = explode(PHP_EOL, htmlspecialcharsBack($text));
        $result = [];

        foreach ($lines as $line) {
            $start = strpos($line, '<') + 1;
            $end = strpos($line, '>');
            $tag = substr($line, $start, $end - $start);

            if (!in_array($tag, ['virtues', 'limitations', 'comment'])) {
                continue;
            }

            $content = strip_tags($line);
            $result[$tag] = $content;
        }

        return $result;
    }

    public static function updateExtendedReviewsProps($commentId, $action = '')
    {
        if (Loader::IncludeModule('blog') && Loader::IncludeModule('iblock')) {
            $comment = \CBlogComment::GetByID($commentId);

            if ($comment) {
                $product = \CIBlockElement::GetList(
                    [],
                    ['PROPERTY_BLOG_POST_ID' => $comment['POST_ID']],
                    false,
                    ['nTopCount' => '1'],
                    ['ID', 'PROPERTY_BLOG_POST_ID', 'IBLOCK_ID']
                )->Fetch();
                if ($product) {
                    $productId = $product['ID'];
                }

                $commentsCount = $commentsRating = $commentsCountRaiting = 0;
                $publicCommentsIds = [];
                $resBlog = \CBlogComment::GetList(
                    ['ID' => 'DESC'],
                    ['POST_ID' => $comment['POST_ID'], 'PARENT_ID' => false, 'PUBLISH_STATUS' => 'P'],
                    false,
                    false,
                    ['ID', 'UF_ASPRO_COM_RATING']
                );
                while ($comment = $resBlog->Fetch()) {
                    ++$commentsCount;
                    $publicCommentsIds[] = $comment['ID'];

                    if ($comment['UF_ASPRO_COM_RATING']) {
                        ++$commentsCountRaiting;
                        $commentsRating += $comment['UF_ASPRO_COM_RATING'];
                    }
                }

                if ($action == 'delete') {
                    if (in_array($commentId, $publicCommentsIds)) {
                        --$commentsCount;
                    }
                }

                foreach (GetModuleEvents(Solution::moduleID, 'OnAspro'.ucfirst(__FUNCTION__), true) as $arEvent) {
                    ExecuteModuleEventEx($arEvent, [&$commentsCount, &$commentsRating, &$commentsCountRaiting]);
                }

                $catalogIblockId = $product['IBLOCK_ID'];
                if ($catalogIblockId) {
                    \CIBlock::clearIblockTagCache($catalogIblockId);
                    if ($commentsRating) {
                        $value = round($commentsRating / $commentsCountRaiting, 1);
                        \CIBlockElement::SetPropertyValuesEx($productId, $catalogIblockId, ['EXTENDED_REVIEWS_COUNT' => $commentsCount, 'EXTENDED_REVIEWS_RAITING' => $value]);
                    } else {
                        \CIBlockElement::SetPropertyValuesEx($productId, $catalogIblockId, ['EXTENDED_REVIEWS_COUNT' => $commentsCount, 'EXTENDED_REVIEWS_RAITING' => 0]);
                    }
                }
            }
        }
    }

    public static function processComments(array &$arResult, array $arParams, ?array &$arComments, array $arDBComments): array
    {
        $arSortedComments = [];
        $ratingValue = $ratingCount = 0;

        $arResult['AVAILABLE_PHOTO'] = $arResult['AVAILABLE_TEXT'] = false;
        $arResult['AVAILABLE_RATING'] = $arResult['REVIEWS_COUNT_PER_OID'] = [];

        foreach ($arComments as $page => &$comments) {
            foreach ($comments as &$comment) {
                $inputText = $comment['~POST_TEXT'];

                $pattern = '/<virtues>(.*?)<\/virtues>/s';
                preg_match($pattern, $inputText, $matches);
                $virtues = $matches[1];

                $pattern = '/<limitations>(.*?)<\/limitations>/s';
                preg_match($pattern, $inputText, $matches);
                $limitations = $matches[1];

                $pattern = '/<comment>(.*?)<\/comment>/s';
                preg_match($pattern, $inputText, $matches);
                $commentText = $matches[1];

                $comment['TEXT']['TYPE'] = 'PARENT';
                $comment['TEXT']['VIRTUES'] = $virtues;
                $comment['TEXT']['LIMITATIONS'] = $limitations;
                $comment['TEXT']['COMMENT'] = $commentText;
                $comment['HAS_COMMENT'] = strlen($virtues) || strlen($limitations) || strlen($commentText);

                $resImages = \CBlogImage::GetList(['ID' => 'DESC'], ['COMMENT_ID' => $comment['ID']]);
                while ($arImage = $resImages->Fetch()) {
                    $comment['IMAGES'][] = $arImage;
                }

                if (isset($arDBComments[$comment['ID']])) {
                    $comment['UF_ASPRO_COM_RATING'] = $arDBComments[$comment['ID']]['UF_ASPRO_COM_RATING'];
                    $comment['UF_ASPRO_COM_LIKE'] = $arDBComments[$comment['ID']]['UF_ASPRO_COM_LIKE'];
                    $comment['UF_ASPRO_COM_DISLIKE'] = $arDBComments[$comment['ID']]['UF_ASPRO_COM_DISLIKE'];
                    $comment['UF_ASPRO_COM_APPROVE'] = $arDBComments[$comment['ID']]['UF_ASPRO_COM_APPROVE'];
                    $comment['UF_ASPRO_COM_OFFER_ID'] = $arDBComments[$comment['ID']]['UF_ASPRO_COM_OFFER_ID'];

                    if ($comment['UF_ASPRO_COM_RATING']) {
                        ++$ratingCount;
                        $ratingValue += $arDBComments[$comment['ID']]['UF_ASPRO_COM_RATING'];
                    }
                }

                if (!static::checkOfferFilterCondition($comment, $arParams)) {
                    $arResult['AVAILABLE_RATING'][] = $comment['UF_ASPRO_COM_RATING'];
                }

                // filter comments
                if (static::checkCommentFilterConditionFail($comment, $arParams)) {
                    continue;
                }

                if ($comment['UF_ASPRO_COM_OFFER_ID']) {
                    if (!$arResult['REVIEWS_COUNT_PER_OID'][$comment['UF_ASPRO_COM_OFFER_ID']]) {
                        $arResult['REVIEWS_COUNT_PER_OID'][$comment['UF_ASPRO_COM_OFFER_ID']] = 1;
                    } else {
                        ++$arResult['REVIEWS_COUNT_PER_OID'][$comment['UF_ASPRO_COM_OFFER_ID']];
                    }
                }

                if (!$arResult['AVAILABLE_PHOTO']) {
                    $arResult['AVAILABLE_PHOTO'] = (bool)$comment['IMAGES'];
                }
                if (!$arResult['AVAILABLE_TEXT']) {
                    $arResult['AVAILABLE_TEXT'] = (bool)$comment['HAS_COMMENT'];
                }

                $arResult['IMAGES'] = array_merge($arResult['IMAGES'], (array) $comment['IMAGES']);

                if (!$comment['PARENT_ID']) {
                    $arSortedComments[] = $comment;
                }
            }
        }

        unset($comment, $comments);

        if ($ratingCount) {
            $arResult['ALL_RATING_VALUE'] = round($ratingValue / $ratingCount, 1);
        }

        return $arSortedComments;
    }

    public static function checkCommentFilterConditionFail(array $comment, array $arParams): bool
    {
        return static::checkOfferFilterCondition($comment, $arParams)
            || static::checkRatingFilterCondition($comment, $arParams)
            || static::checkTextFilterCondition($comment, $arParams)
            || static::checkPhotoFilterCondition($comment, $arParams);
    }

    public static function checkOfferFilterCondition(array $comment, array $arParams): bool
    {
        $request = Application::getInstance()->getContext()->getRequest();

        return in_array('OFFER', $arParams['REVIEW_FILTER_BUTTONS'])
            && $arParams['OFFER_ID']
            && $request['reviewsVariantMode'] === 'offer'
            && $request['OFFER_ID'] !== 'all'
            && (int) $request['OFFER_ID'] !== (int) $comment['UF_ASPRO_COM_OFFER_ID'];
    }

    protected static function checkRatingFilterCondition(array $comment, array $arParams): bool
    {
        $session = Application::getInstance()->getSession();

        if (!in_array('RATING', $arParams['REVIEW_FILTER_BUTTONS'])) {
            return false;
        }

        if (!$comment['UF_ASPRO_COM_RATING']) {
            return false;
        }

        if (!isset($session['REVIEW_FILTER']['RATING'])) {
            return false;
        }

        if (is_array($session['REVIEW_FILTER']['RATING'])) {
            return !in_array($comment['UF_ASPRO_COM_RATING'], $session['REVIEW_FILTER']['RATING']);
        } else {
            return $session['REVIEW_FILTER']['RATING'] !== 'all'
                && $session['REVIEW_FILTER']['RATING'] !== $comment['UF_ASPRO_COM_RATING'];
        }
    }

    protected static function checkTextFilterCondition(array $comment, array $arParams): bool
    {
        $session = Application::getInstance()->getSession();

        return in_array('TEXT', $arParams['REVIEW_FILTER_BUTTONS'])
            && isset($session['REVIEW_FILTER']['TEXT'])
            && !$comment['HAS_COMMENT'];
    }

    protected static function checkPhotoFilterCondition(array $comment, array $arParams): bool
    {
        $session = Application::getInstance()->getSession();

        return in_array('PHOTO', $arParams['REVIEW_FILTER_BUTTONS'])
            && isset($session['REVIEW_FILTER']['PHOTO'])
            && !isset($comment['IMAGES']);
    }
}
