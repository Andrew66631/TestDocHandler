<?php

declare(strict_types=1);

namespace App\Services;

use Carbon\Carbon;

final class DocumentValidatorService
{
    public function validate(
        array $row
    ): array {

        $errors = [];

        /*
         * document_number
         */

        if (
            empty(
            $row['document_number']
            )
        ) {

            $errors['document_number'][] =
                'Field is required';

        } elseif (
            !preg_match(
                '/^[A-Za-z0-9\-]{1,50}$/',
                $row['document_number']
            )
        ) {

            $errors['document_number'][] =
                'Only letters, digits and dash allowed';
        }

        /*
         * title
         */

        if (
            empty($row['title'])
        ) {

            $errors['title'][] =
                'Field is required';

        } elseif (
            mb_strlen(
                $row['title']
            ) > 255
        ) {

            $errors['title'][] =
                'Maximum length 255';
        }

        /*
         * author
         */

        if (
            empty(
            $row['author']
            )
        ) {

            $errors['author'][] =
                'Field is required';

        } elseif (
            !preg_match(
                '/^[А-Яа-яЁё\s\-]{1,150}$/u',
                $row['author']
            )
        ) {

            $errors['author'][] =
                'Only Cyrillic allowed';
        }

        /*
         * date
         */

        $parsedDate = $this
            ->validateDate(
                $row['date']
            );

        if (!$parsedDate) {

            $errors['date'][] =
                'Invalid date';
        }

        /*
         * amount
         */

        $amount = $this
            ->validateAmount(
                $row['amount']
            );

        if ($amount === null) {

            $errors['amount'][] =
                'Invalid amount';
        }

        /*
         * sanitization
         */

        $title = $this
            ->sanitizeTitle(
                $row['title']
            );

        $description = $this
            ->sanitizeDescription(
                $row['description']
                ?? null
            );

        return [

            'valid' =>
                empty($errors),

            'errors' =>
                $errors,

            'date' =>
                $parsedDate,

            'amount' =>
                $amount,

            'title' =>
                $title,

            'description' =>
                $description,
        ];
    }

    public function sanitizeTitle(
        ?string $title
    ): string {

        if (!$title) {
            return '';
        }

        return trim(
            strip_tags(
                str_replace(
                    [
                        '<',
                        '>',
                        '&',
                        '"',
                        "'",
                        ';',
                    ],
                    '',
                    $title
                )
            )
        );
    }

    public function sanitizeDescription(
        ?string $description
    ): ?string {

        if (!$description) {
            return null;
        }

        $description = strip_tags(
            $description
        );

        $description = str_replace(
            [
                '<',
                '>',
                '&',
                '"',
                "'",
                ';',
            ],
            '',
            $description
        );

        return trim(
            mb_substr(
                $description,
                0,
                1000
            )
        );
    }

    public function validateDate(
        mixed $value
    ): ?string {

        if (empty($value)) {
            return null;
        }

        /*
         * Excel serial date
         */

        if (is_numeric($value)) {

            return Carbon::create(
                1899,
                12,
                30
            )
                ->addDays((int) $value)
                ->format('Y-m-d');
        }

        $formats = [
            'd.m.Y',
            'd-m-Y',
            'Y-m-d',
        ];

        foreach ($formats as $format) {

            try {

                $date = Carbon::createFromFormat(
                    $format,
                    trim((string) $value)
                );

                if (
                    $date->format($format)
                    === trim((string) $value)
                ) {

                    return $date->format(
                        'Y-m-d'
                    );
                }

            } catch (\Throwable) {
                continue;
            }
        }

        return null;
    }

    public function validateAmount(
        mixed $value
    ): ?float {

        if (
            $value === null
        ) {

            return null;
        }

        $value = str_replace(
            ',',
            '.',
            (string)$value
        );

        if (
            !preg_match(
                '/^\d+(\.\d{1,2})?$/',
                $value
            )
        ) {

            return null;
        }

        $amount = (float)$value;

        if (
            $amount <= 0
        ) {

            return null;
        }

        return $amount;
    }
}