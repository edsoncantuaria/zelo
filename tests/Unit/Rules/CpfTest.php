<?php

namespace Tests\Unit\Rules;

use App\Rules\Cpf;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;

class CpfTest extends TestCase
{
    public function test_aceita_cpf_valido(): void
    {
        $v = Validator::make(['cpf' => '529.982.247-25'], ['cpf' => [new Cpf]]);
        $this->assertTrue($v->passes());
    }

    public function test_rejeita_cpf_invalido(): void
    {
        $v = Validator::make(['cpf' => '111.111.111-11'], ['cpf' => [new Cpf]]);
        $this->assertTrue($v->fails());

        $v2 = Validator::make(['cpf' => '123.456.789-00'], ['cpf' => [new Cpf]]);
        $this->assertTrue($v2->fails());
    }
}
