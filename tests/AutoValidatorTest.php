<?php

namespace Weloveahmed\AutoValidator\Tests;

use Weloveahmed\AutoValidator\Facades\AutoValidator;
use Illuminate\Foundation\Auth\User;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    protected $table = 'employees';
}

class AutoValidatorTest extends TestCase
{
    /** @test */
    public function it_can_generate_rules_for_store_context()
    {
        $rules = AutoValidator::for(Employee::class)->store()->rules();
        // var_dump($rules['email']);

        $this->assertArrayHasKey('name', $rules);
        $this->assertContains('required', $rules['name']);
        $this->assertContains('string', $rules['name']);

        $this->assertArrayHasKey('email', $rules);
        $this->assertContains('required', $rules['email']);
        $this->assertTrue(collect($rules['email'])->contains(function ($rule) {
            return $rule instanceof \Illuminate\Validation\Rules\Unique;
        }));

        $this->assertArrayHasKey('age', $rules);
        $this->assertContains('nullable', $rules['age']);
        $this->assertContains('integer', $rules['age']);

        $this->assertArrayHasKey('department_id', $rules);
        $this->assertContains('exists:departments,id', $rules['department_id']);
    }

    /** @test */
    public function it_can_generate_rules_for_update_context_ignoring_id()
    {
        $rules = AutoValidator::for(Employee::class)->update(1)->rules();

        $this->assertArrayHasKey('email', $rules);
        $this->assertTrue(collect($rules['email'])->contains(function ($rule) {
            $ruleString = (string)$rule;
            return $rule instanceof \Illuminate\Validation\Rules\Unique && (str_contains($ruleString, 'ignore') || str_contains($ruleString, '"1"'));
        }));
    }

    /** @test */
    public function it_ignores_default_columns()
    {
        $rules = AutoValidator::for(Employee::class)->store()->rules();

        $this->assertArrayNotHasKey('id', $rules);
        $this->assertArrayNotHasKey('created_at', $rules);
        $this->assertArrayNotHasKey('updated_at', $rules);
    }
}
