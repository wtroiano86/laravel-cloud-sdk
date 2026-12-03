<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\Cloud\Requests\Environments;

use WTroiano\Cloud\Fields;
use WTroiano\Cloud\Omitted;

final readonly class EnableEnvironmentErrorMonitoringRequest extends Fields
{
    /**
     * @param  list<string>|Omitted  $redactRequestPayloadFields
     * @param  list<string>|Omitted  $redactHeaders
     * @param  list<string>|Omitted  $redactCommandInputFields
     */
    public function __construct(
        public bool|Omitted $captureRequestPayload = Omitted::Value,
        public array|Omitted $redactRequestPayloadFields = Omitted::Value,
        public array|Omitted $redactHeaders = Omitted::Value,
        public array|Omitted $redactCommandInputFields = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'capture_request_payload' => $this->captureRequestPayload,
            'redact_request_payload_fields' => $this->redactRequestPayloadFields,
            'redact_headers' => $this->redactHeaders,
            'redact_command_input_fields' => $this->redactCommandInputFields,
        ];
    }
}
