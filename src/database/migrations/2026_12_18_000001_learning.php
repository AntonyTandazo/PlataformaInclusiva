<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['lesson_progress', 'exercise_attempts'] as $name) {
            Schema::create($name, function (Blueprint $table) use ($name) {
                $table->id();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->foreignId('lesson_id')->constrained()->cascadeOnDelete();
                if ($name === 'lesson_progress') {
                    $table->unique(['user_id', 'lesson_id']);
                } else {
                    $table->boolean('passed');
                }
                $table->timestamp('created_at');
            });
        }
        Schema::table('user_stats', fn (Blueprint $table) => $table->boolean('show_in_ranking')->default(false)->change());
        foreach (DB::table('exercises')->where('prompt', '¿Cuántos puntos tiene una celda Braille estándar?')->get() as $row) {
            if (json_decode($row->payload, true) == ['options' => ['3', '6', '9', '12']]) {
                DB::table('exercises')->where('id', $row->id)->update(['payload' => json_encode(['correct' => 1, 'options' => ['3', '6', '9', '12']])]);
            }
        }
        foreach (DB::table('exercises')->where('prompt', 'Empareja la letra con su patrón de puntos')->get() as $row) {
            if (json_decode($row->payload, true) == ['matches' => ['A' => '1', 'B' => '12', 'C' => '14', 'D' => '145', 'E' => '15', 'F' => '124', 'G' => '1245', 'H' => '125', 'I' => '245', 'J' => '1245']]) {
                DB::table('exercises')->where('id', $row->id)->update(['payload' => json_encode(['matches' => ['A' => '1', 'B' => '12', 'C' => '14', 'D' => '145', 'E' => '15', 'F' => '124', 'G' => '1245', 'H' => '125', 'I' => '24', 'J' => '245']])]);
            }
        }
        foreach (DB::table('exercises')->where('prompt', '¿Cómo se representa el número 5 en Braille?')->get() as $row) {
            if (json_decode($row->payload, true) == ['options' => ['signo numeral + E', 'puntos 1-5', 'puntos 1-2-3-4', 'solo punto 5']]) {
                DB::table('exercises')->where('id', $row->id)->update(['payload' => json_encode(['correct' => 0, 'options' => ['signo numeral + E', 'puntos 1-5', 'puntos 1-2-3-4', 'solo punto 5']])]);
            }
        }

        foreach (DB::table('exercises')->where('prompt', '¿Cuál es la práctica incorrecta al saludar a una persona ciega?')->get() as $row) {
            if (json_decode($row->payload, true) == ['options' => ['Presentarte con tu nombre', 'Gritar al hablar', 'Ofrecer ayuda', 'Indicar cuando te vas']]) {
                DB::table('exercises')->where('id', $row->id)->update(['payload' => json_encode(['correct' => 1, 'options' => ['Presentarte con tu nombre', 'Gritar al hablar', 'Ofrecer ayuda', 'Indicar cuando te vas']])]);
            }
        }
        foreach (DB::table('exercises')->where('prompt', '¿Cuál es la práctica incorrecta al hablar con una persona sorda?')->get() as $row) {
            if (json_decode($row->payload, true) == ['options' => ['Hablar claramente', 'Tapar la boca', 'Usar gestos', 'Mantener contacto visual']]) {
                DB::table('exercises')->where('id', $row->id)->update(['payload' => json_encode(['correct' => 1, 'options' => ['Hablar claramente', 'Tapar la boca', 'Usar gestos', 'Mantener contacto visual']])]);
            }
        }
        foreach (DB::table('exercises')->where('prompt', '¿Cuál de estos es un principio de Lectura Fácil?')->get() as $row) {
            if (json_decode($row->payload, true) == ['options' => ['Frases largas y complejas', 'Vocabulario técnico sin explicar', 'Oraciones cortas y claras', 'Jerga especializada']]) {
                DB::table('exercises')->where('id', $row->id)->update(['payload' => json_encode(['correct' => 2, 'options' => ['Frases largas y complejas', 'Vocabulario técnico sin explicar', 'Oraciones cortas y claras', 'Jerga especializada']])]);
            }
        }
        DB::table('lesson_contents')->where('body', 'Las letras A hasta J en Braille usan combinaciones de los puntos 1 a 5. La A es punto 1 solo, la B es puntos 1 y 2, la C es puntos 1 y 4, y así sucesivamente hasta la J que es puntos 1, 2, 4 y 5.')->update(['body' => 'Las letras A hasta J en Braille usan combinaciones de los puntos 1 a 5. La A es punto 1 solo, la B es puntos 1 y 2, la C es puntos 1 y 4, y así sucesivamente hasta la J que es puntos 2, 4 y 5.']);
        DB::table('lesson_contents')->where('body', 'En Braille español, los números se representan usando el signo numeral (puntos 1, 2, 3, 4, 5, 6) combinado con las letras A-J. El signo numeral indica que los caracteres siguientes son números. Por ejemplo, el número 1 es signo numeral + A, el 2 es signo numeral + B, etc.')->update(['body' => 'En Braille español, los números se representan usando el signo numeral (puntos 3, 4, 5 y 6) combinado con las letras A-J. El signo numeral indica que los caracteres siguientes son números. Por ejemplo, el número 1 es signo numeral + A, el 2 es signo numeral + B, etc.']);

    }

    public function down(): void
    {
        Schema::dropIfExists('exercise_attempts');
        Schema::dropIfExists('lesson_progress');
        Schema::table('user_stats', fn (Blueprint $table) => $table->boolean('show_in_ranking')->default(true)->change());
    }
};
