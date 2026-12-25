<?php

namespace Wexample\Pseudocode\Tests\Item\Function;

use Wexample\Helpers\Testing\Traits\WithYamlTestCase;
use Wexample\Pseudocode\Config\FunctionConfig;
use Wexample\Pseudocode\Tests\AbstractGeneratorTestCase;

class FunctionItemTest extends AbstractGeneratorTestCase
{
    use WithYamlTestCase;

    protected function getItemType(): string
    {
        return FunctionConfig::class;
    }

    /**
     * Test conversion of a basic function with parameters and return type
     */
    public function testBasicFunctionToPseudocode(): void
    {
        $this->assertCodeToPseudocode('basic_function');
    }

    /**
     * Test conversion of a function with complex parameters and PHPDoc
     */
    public function testComplexFunctionToPseudocode(): void
    {
        $this->assertCodeToPseudocode('complex_function');
    }

    /**
     * Test conversion of a basic function with parameters and return type
     */
    public function testBasicFunctionToCode(): void
    {
        $this->assertPseudocodeToCode('basic_function');
    }

    /**
     * Test conversion of a function with complex parameters and PHPDoc
     */
    public function testComplexFunctionToCode(): void
    {
        $this->assertPseudocodeToCode('complex_function');
    }

    /**
     * A description holding what ends a comment — the star and slash of a
     * path — does not end the one it is written in.
     */
    public function testFunctionDescribedWithACommentEndToCode(): void
    {
        $this->assertPseudocodeToCode('function_described_with_a_glob');
    }
}
