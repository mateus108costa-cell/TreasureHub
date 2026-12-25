<?php

declare(strict_types=1);

namespace common\tests\Unit\Models;

use Codeception\Test\Unit;
use common\fixtures\CategoriaFixture;
use common\models\Artigo;
use common\tests\Support\UnitTester;

final class ArtigoTest extends Unit
{
    protected UnitTester $tester;

    public function _fixtures(): array
    {
        return [
            'categoria' => [
                'class' => CategoriaFixture::class,
                'dataFile' => codecept_data_dir() . 'categoria.php',
            ],
        ];
    }

    // Campos obrigatórios
    public function testCamposObrigatorios(): void
    {
        $artigo = new Artigo();

        $this->assertFalse($artigo->validate());
        $this->assertArrayHasKey('categoria_id', $artigo->errors);
        $this->assertArrayHasKey('titulo', $artigo->errors);
    }

    // Tipos de dados, intervalos e valores permitidos
    public function testRegrasDeValidacao(): void
    {
        $artigo = new Artigo();
        $artigo->categoria_id = 1;
        $artigo->titulo = str_repeat('a', 256);
        $artigo->preco = -10;
        $artigo->stock = -1;
        $artigo->estado_venda = 'emprestado';

        $this->assertFalse($artigo->validate());
        $this->assertArrayHasKey('titulo', $artigo->errors);
        $this->assertArrayHasKey('preco', $artigo->errors);
        $this->assertArrayHasKey('stock', $artigo->errors);
        $this->assertArrayHasKey('estado_venda', $artigo->errors);
    }

    // Gravação na base de dados e mudança de estado
    public function testGravarEVenderArtigo(): void
    {
        $artigo = new Artigo([
            'categoria_id' => 1,
            'titulo' => 'Moeda de teste',
            'preco' => 25,
            'stock' => 1,
        ]);

        $this->assertTrue($artigo->save());
        $this->tester->seeRecord(Artigo::class, ['titulo' => 'Moeda de teste']);

        $artigo->setEstadoVendaToVendido();
        $this->assertTrue($artigo->save());
        $this->assertTrue($artigo->isEstadoVendaVendido());
        $this->tester->seeRecord(Artigo::class, [
            'id' => $artigo->id,
            'estado_venda' => Artigo::ESTADO_VENDA_VENDIDO,
        ]);
    }
}
