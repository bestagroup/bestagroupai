<?php
namespace App\Support;
use Carbon\CarbonImmutable;
use IntlDateFormatter;
use InvalidArgumentException;
final class Dates
{
    public static function digits(string $text): string
    {
        return strtr($text,array_combine(mb_str_split('۰۱۲۳۴۵۶۷۸۹٠١٢٣٤٥٦٧٨٩'),str_split('01234567890123456789')));
    }

    private static function formatter(): IntlDateFormatter
    {
        $f = new IntlDateFormatter('en_US@calendar=persian',0,0,'Asia/Tehran',IntlDateFormatter::TRADITIONAL,'yyyy/MM/dd');
        $f->setLenient(false);
        return $f;
    }

    public static function fa(mixed $value): string
    {
        return $value ? self::formatter()->format(CarbonImmutable::parse($value,'Asia/Tehran')->timestamp) : '—';
    }

    public static function gregorian(string $jalali): string
    {
        $date=str_replace('-','/',self::digits(trim($jalali)));
        if(!preg_match('~^1[2-5][0-9]{2}/[0-9]{2}/[0-9]{2}$~D',$date)) throw new InvalidArgumentException('تاریخ شمسی نامعتبر است.');
        $f=self::formatter();
        $timestamp=$f->parse($date);
        if($timestamp===false || $f->format($timestamp)!==$date)throw new InvalidArgumentException('تاریخ شمسی نامعتبر است.');
        return CarbonImmutable::createFromTimestamp($timestamp,'Asia/Tehran')->format('Y-m-d');
    }
}
