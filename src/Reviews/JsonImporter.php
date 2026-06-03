<?php

declare(strict_types=1);

namespace BM\WooReviewCenter\Reviews;

use JsonException;
use Throwable;

final class JsonImporter
{
    private ReviewRepository $repository;
    private ReviewValidator $validator;

    public function __construct(ReviewRepository $repository, ReviewValidator $validator)
    {
        $this->repository = $repository;
        $this->validator = $validator;
    }

    public function import(string $rawJson, ?int $fallbackProductId): ImportResult
    {
        $result = new ImportResult();

        try {
            $decoded = json_decode($rawJson, true, 32, JSON_THROW_ON_ERROR);
        } catch (JsonException $e) {
            $result->addError(0, [sprintf(
                /* translators: %s: parser message */
                __('JSON parse error: %s', 'woo-review-center'),
                $e->getMessage()
            )]);
            return $result;
        }

        if (!is_array($decoded) || array_keys($decoded) !== range(0, count($decoded) - 1)) {
            $result->addError(0, [__('JSON must be an array of review objects.', 'woo-review-center')]);
            return $result;
        }

        $touchedProducts = [];

        foreach ($decoded as $index => $row) {
            if (!is_array($row)) {
                $result->addError($index, [__('Row is not an object.', 'woo-review-center')]);
                continue;
            }

            $input = ReviewInput::fromArray($row, $fallbackProductId);
            $errors = $this->validator->validate($input);

            if ($errors) {
                $result->addError($index, $errors);
                continue;
            }

            try {
                $this->repository->create($input);
                $result->created++;
                $touchedProducts[$input->productId] = true;
            } catch (Throwable $e) {
                $result->addError($index, [$e->getMessage()]);
            }
        }

        foreach (array_keys($touchedProducts) as $productId) {
            $this->repository->clearProductTransients((int)$productId);
        }

        return $result;
    }
}
