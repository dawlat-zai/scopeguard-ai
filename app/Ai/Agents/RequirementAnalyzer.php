<?php

namespace App\Ai\Agents;

use Illuminate\Contracts\JsonSchema\JsonSchema;
use Laravel\Ai\Contracts\Agent;
use Laravel\Ai\Contracts\Conversational;
use Laravel\Ai\Contracts\HasStructuredOutput;
use Laravel\Ai\Contracts\HasTools;
use Laravel\Ai\Promptable;
use Stringable;

class RequirementAnalyzer implements Agent, Conversational, HasTools, HasStructuredOutput
{
    use Promptable;

    /**
     * Get the instructions that the agent should follow.
     */
    public function instructions(): Stringable|string
    {
        return 'You are a senior software architect. Analyze the client requirement and provide structured output for ambiguities, missing clarifications, risky assumptions, suggested questions, and risk level.';
    }

    /**
     * Get the list of messages comprising the conversation so far.
     */
    public function messages(): iterable
    {
        return [];
    }

    /**
     * Get the tools available to the agent.
     *
     * @return Tool[]
     */
    public function tools(): iterable
    {
        return [];
    }

    /**
     * Get the agent's structured output schema definition.
     */
    public function schema(JsonSchema $schema): array
    {
        return [
            'ambiguities' => $schema->array()->items($schema->string()),
            'missing_clarifications' => $schema->array()->items($schema->string()),
            'risky_assumptions' => $schema->array()->items($schema->string()),
            'suggested_questions' => $schema->array()->items($schema->string()),
            'risk_level' => $schema->string(),
        ];
    }
}
