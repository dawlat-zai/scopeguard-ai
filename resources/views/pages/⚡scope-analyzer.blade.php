<?php

use Livewire\Component;
use Livewire\Attributes\Validate;
use App\Ai\Agents\RequirementAnalyzer;
use App\Models\ScopeguardEntry;

new class extends Component
{
    #[Validate('required|string|min:10')]
    public string $clientRequirement = '';

    public ?array $structured = null;

    public function analyze(): void
    {
        $this->validate();

        $response = (new RequirementAnalyzer)->prompt(
            "Analyze this requirement:\n\n{$this->clientRequirement}"
        );

        $this->structured = [
            'ambiguities' => $response['ambiguities'],
            'missing_clarifications' => $response['missing_clarifications'],
            'risky_assumptions' => $response['risky_assumptions'],
            'suggested_questions' => $response['suggested_questions'],
            'risk_level' => $response['risk_level'],
        ];

        ScopeguardEntry::create([
            'input_text' => $this->clientRequirement,
            'ai_response' => $this->structured,
        ]);
    }
};
?>

<div class="max-w-3xl mx-auto p-6 m-6 bg-white shadow-md rounded-lg">
    <h1 class="text-3xl font-bold mb-6 text-gray-800">ScopeGuard AI</h1>

    <textarea
        wire:model.defer="clientRequirement"
        rows="6"
        class="w-full border border-gray-300 p-4 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
        placeholder="Paste client requirement here..."
    ></textarea>

    <button
        wire:click="analyze"
        class="mt-4 w-full md:w-auto bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-3 rounded-lg shadow-lg transition-colors duration-200"
    >
        Analyze Scope
    </button>

    @if ($structured)
        <div class="mt-6 bg-gray-50 p-4 rounded-lg shadow-inner">
            <h2 class="text-xl font-semibold mb-3 text-gray-700">Analysis Results</h2>

            <div class="mb-3">
                <h3 class="font-semibold text-gray-600">Ambiguities</h3>
                <ul class="list-disc ml-6 text-gray-700">
                    @foreach ($structured['ambiguities'] ?? [] as $item)
                        <li>{{ $item }}</li>
                    @endforeach
                </ul>
            </div>

            <div class="mb-3">
                <h3 class="font-semibold text-gray-600">Missing Clarifications</h3>
                <ul class="list-disc ml-6 text-gray-700">
                    @foreach ($structured['missing_clarifications'] ?? [] as $item)
                        <li>{{ $item }}</li>
                    @endforeach
                </ul>
            </div>

            <div class="mb-3">
                <h3 class="font-semibold text-gray-600">Risk Level</h3>
                <span
                    class="inline-block px-3 py-1 rounded-full font-semibold
                    {{ $structured['risk_level'] === 'High' ? 'bg-red-500 text-white' : ($structured['risk_level'] === 'Medium' ? 'bg-yellow-400 text-gray-900' : 'bg-green-500 text-white') }}"
                >
                    {{ $structured['risk_level'] ?? 'N/A' }}
                </span>
            </div>
        </div>
    @endif
</div>
