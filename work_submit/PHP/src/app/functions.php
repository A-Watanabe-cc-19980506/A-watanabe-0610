<?php
// エスケープ処理
function h ($str)
{
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

// 全角スペース＋半角スペースチェック
function checkSpace ($value)
{
    return preg_replace('/^[\s　]+|[\s　]+$/u', '', $value);
}