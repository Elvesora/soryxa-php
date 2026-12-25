<?php

namespace Elvesora\SoryxaPHP\Responses;

class Usage {
    public function __construct(
        public readonly ?int $remaining,
        public readonly ?int $limit,
    ) {
    }

    public static function fromArray(array $data): self {
        return new self(
            remaining: $data['remaining'] ?? null,
            limit: $data['limit'] ?? null,
        );
    }

    public function usagePercent(): ?float {
        if ($this->remaining === null || $this->limit === null) {
            return null;
        }

        return $this->limit > 0
            ? round((($this->limit - $this->remaining) / $this->limit) * 100, 2)
            : 0;
    }

    public function toArray(): array {
        return [
            'remaining' => $this->remaining,
            'limit' => $this->limit,
        ];
    }
}
