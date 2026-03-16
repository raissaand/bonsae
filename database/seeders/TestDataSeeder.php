<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Professor;
use App\Models\Turma;
use App\Models\Aluno;
use App\Models\Atividade;
use App\Models\Participacao;
use Illuminate\Support\Facades\DB;

class TestDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Criar turma
        $turma = Turma::create(['nome' => 'Turma A']);

        // Criar professores
        $professores = [
            ['nome' => 'Professor A', 'departamento' => 'Matemática'],
            ['nome' => 'Professor B', 'departamento' => 'História'],
        ];

        foreach ($professores as $professorData) {
            Professor::create($professorData);
        }

        // Relacionar professores à turma
        DB::table('professor_turma')->insert([
            ['professor_id' => 1, 'turma_id' => 1],
            ['professor_id' => 2, 'turma_id' => 1],
        ]);

        // Criar 500 alunos
        $alunos = [];
        for ($i = 1; $i <= 500; $i++) {
            $alunos[] = [
                'nome' => "Aluno $i",
                'email' => "aluno$i@exemplo.com",
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }
        
        // Inserir em lotes para melhor performance
        $chunks = array_chunk($alunos, 100);
        foreach ($chunks as $chunk) {
            DB::table('alunos')->insert($chunk);
        }

        // Criar 20 atividades
        $atividades = [];
        for ($i = 1; $i <= 20; $i++) {
            $tipo = ($i % 2 == 0) ? 'Prova' : 'Trabalho';
            $atividades[] = [
                'nome' => "Atividade $i",
                'tipo' => $tipo,
                'turma_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }
        
        DB::table('atividades')->insert($atividades);

        // Criar 10.000 participações com dados aleatórios
        $participacoes = [];
        for ($i = 1; $i <= 10000; $i++) {
            $aluno_id = rand(1, 500);
            $atividade_id = rand(1, 20);
            $presenca = rand(0, 1) > 0.2; // 80% de presença
            $horas = round(rand(0, 500) / 100, 2); // 0 a 5 horas
            $nota = round(rand(0, 1000) / 100, 2); // 0 a 10
            $conceitos = ['A', 'B', 'C', 'D', 'E'];
            $conceito = $conceitos[array_rand($conceitos)];
            $status = ['Aprovado', 'Reprovado', 'Pendente'][array_rand(['Aprovado', 'Reprovado', 'Pendente'])];

            $participacoes[] = [
                'aluno_id' => $aluno_id,
                'atividade_id' => $atividade_id,
                'turma_id' => 1,
                'presenca' => $presenca,
                'horas' => $horas,
                'nota' => $nota,
                'conceito' => $conceito,
                'status_avaliacao' => $status,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        // Inserir participações em lotes
        $chunks = array_chunk($participacoes, 500);
        foreach ($chunks as $chunk) {
            DB::table('participacoes')->insert($chunk);
        }

        $this->command->info('Dados criados com sucesso:');
        $this->command->info('- 1 Turma');
        $this->command->info('- 2 Professores');
        $this->command->info('- 500 Alunos');
        $this->command->info('- 20 Atividades');
        $this->command->info('- 10.000 Participações');
    }
}
