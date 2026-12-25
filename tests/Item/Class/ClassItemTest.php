<?php

namespace Wexample\Pseudocode\Tests\Item\Class;

use Wexample\Helpers\Testing\Traits\WithYamlTestCase;
use Wexample\Pseudocode\Config\ClassConfig;
use Wexample\Pseudocode\Tests\AbstractGeneratorTestCase;

class ClassItemTest extends AbstractGeneratorTestCase
{
    use WithYamlTestCase;

    protected function getItemType(): string
    {
        return ClassConfig::class;
    }

    /**
     * Test conversion of a basic class with properties and methods
     */
    public function testBasicClassToPseudocode(): void
    {
        $this->assertCodeToPseudocode('basic_calculator');
    }

    /**
     * Test conversion of a basic class with properties and methods
     */
    public function testBasicClassToCode(): void
    {
        $this->assertPseudocodeToCode('basic_calculator');
    }

    /**
     * A property that may be null, one defaulting to an array, a constructor
     * and a method saying nothing of what it returns: what the exporter
     * writes of them.
     */
    public function testNullablePropertyArrayDefaultAndConstructorToPseudocode(): void
    {
        $this->assertCodeToPseudocode('stored_note');
    }

    /**
     * And what it wrote comes back as the same class: `?int` for the property
     * that may be null, `[]` for the array, no return type where none was
     * given, a parameter without description, `mixed` not marked nullable.
     */
    public function testNullablePropertyArrayDefaultAndConstructorToCode(): void
    {
        $this->assertPseudocodeToCode('stored_note');
    }

    /**
     * A class extending an exported one says so. Read from code only: the
     * resource needs a namespace for its parent to be found, which the code
     * generated from pseudocode never carries.
     */
    public function testChildClassToPseudocode(): void
    {
        $this->assertCodeToPseudocode('child_shape');
    }
}
