<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\Cloud\Requests\Environments;

use WTroiano\Cloud\Fields;
use WTroiano\Cloud\Omitted;

final readonly class ListEnvironmentLogsQuery extends Fields
{
    /**
     * @param  list<string>|null|Omitted  $instances
     */
    public function __construct(
        public string $from,
        public string $to,
        public string|null|Omitted $query = Omitted::Value,
        public string|null|Omitted $type = Omitted::Value,
        public bool|null|Omitted $caseSensitive = Omitted::Value,
        public bool|null|Omitted $wholeWord = Omitted::Value,
        public array|null|Omitted $instances = Omitted::Value,
        public string|null|Omitted $cursor = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'from' => $this->from,
            'to' => $this->to,
            'query' => $this->query,
            'type' => $this->type,
            'case_sensitive' => $this->caseSensitive,
            'whole_word' => $this->wholeWord,
            'instances[]' => $this->instances,
            'cursor' => $this->cursor,
        ];
    }
}
