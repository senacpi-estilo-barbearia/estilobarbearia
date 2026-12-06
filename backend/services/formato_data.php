<?php

/**
 * Formatação de datas e horários em português, sem depender da extensão intl.
 * Usada pelas notificações e pelas telas da conta do cliente.
 */
class FormatoData
{
    private const MESES = [
        1 => 'jan', 2 => 'fev', 3 => 'mar', 4 => 'abr', 5 => 'mai', 6 => 'jun',
        7 => 'jul', 8 => 'ago', 9 => 'set', 10 => 'out', 11 => 'nov', 12 => 'dez',
    ];

    private const DIAS = [
        1 => 'segunda', 2 => 'terça', 3 => 'quarta', 4 => 'quinta',
        5 => 'sexta', 6 => 'sábado', 7 => 'domingo',
    ];

    public static function dataBr(string $data): string
    {
        $objeto = self::criar($data);
        return $objeto ? $objeto->format('d/m/Y') : $data;
    }

    public static function dataCurta(string $data): string
    {
        $objeto = self::criar($data);
        if (!$objeto) {
            return $data;
        }
        return $objeto->format('d') . ' ' . self::MESES[(int) $objeto->format('n')];
    }

    public static function mesAbreviado(string $data): string
    {
        $objeto = self::criar($data);
        return $objeto ? self::MESES[(int) $objeto->format('n')] : '';
    }

    public static function dia(string $data): string
    {
        $objeto = self::criar($data);
        return $objeto ? $objeto->format('d') : '';
    }

    public static function diaSemana(string $data): string
    {
        $objeto = self::criar($data);
        return $objeto ? self::DIAS[(int) $objeto->format('N')] : '';
    }

    public static function hora(string $hora): string
    {
        return substr($hora, 0, 5);
    }

    private static function criar(string $data): ?DateTimeImmutable
    {
        $objeto = DateTimeImmutable::createFromFormat('!Y-m-d', $data);
        return $objeto && $objeto->format('Y-m-d') === $data ? $objeto : null;
    }
}
