<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Exercise;
use App\Models\Lesson;
use App\Models\LessonContent;
use App\Models\MediaAsset;
use App\Models\Unit;
use Illuminate\Database\Seeder;

class CourseSeeder extends Seeder
{
    public function run(): void
    {
        // Course 1: Braille
        $brailleCourse = Course::updateOrCreate(
            ['slug' => 'braille'],
            [
                'title' => 'Braille: Introducción',
                'description' => 'Curso introductorio para aprender el código Braille',
                'language_type' => 'braille',
                'level' => 'beginner',
                'is_published' => true,
            ]
        );

        // Unit 1 for Braille course
        $brailleUnit = Unit::updateOrCreate(
            ['course_id' => $brailleCourse->id, 'position' => 1],
            ['title' => 'Fundamentos del Braille']
        );

        // Lesson 1 for Braille Unit
        $brailleLesson1 = Lesson::updateOrCreate(
            ['unit_id' => $brailleUnit->id, 'position' => 1],
            [
                'title' => 'Celda y numeración de puntos',
                'summary' => 'Aprende la disposición de los 6 puntos en una celda Braille',
                'est_minutes' => 5,
                'xp_reward' => 10,
            ]
        );

        // Lesson content for Lesson 1 (text type)
        LessonContent::updateOrCreate(
            ['lesson_id' => $brailleLesson1->id, 'position' => 1],
            [
                'type' => 'text',
                'body' => 'La celda Braille consta de 6 puntos dispuestos en dos columnas de tres puntos cada una. Los puntos están numerados del 1 al 6, siendo los del lado izquierdo los puntos 1, 2 y 3, y los del lado derecho los puntos 4, 5 y 6.',
                'alt_text' => 'Ilustración de una celda Braille con los 6 puntos numerados',
                'media_asset_id' => null,
            ]
        );

        // Exercise for Lesson 1
        Exercise::updateOrCreate(
            ['lesson_id' => $brailleLesson1->id, 'position' => 1],
            [
                'type' => 'choice',
                'prompt' => '¿Cuántos puntos tiene una celda Braille estándar?',
                'payload' => json_encode(['correct' => 1, 'options' => ['3', '6', '9', '12']]),
                'xp_reward' => 5,
                'hint' => 'Recuerda que la celda Braille tiene 6 puntos dispuestos en 2 columnas de 3 cada una.',
            ]
        );

        // Lesson 2 for Braille Unit
        $brailleLesson2 = Lesson::updateOrCreate(
            ['unit_id' => $brailleUnit->id, 'position' => 2],
            [
                'title' => 'Alfabeto Braille: letras A-J',
                'summary' => 'Aprende las primeras 10 letras del alfabeto usando combinaciones de puntos',
                'est_minutes' => 7,
                'xp_reward' => 15,
            ]
        );

        // Lesson content for Lesson 2 (text type)
        LessonContent::updateOrCreate(
            ['lesson_id' => $brailleLesson2->id, 'position' => 1],
            [
                'type' => 'text',
                'body' => 'Las letras A hasta J en Braille usan combinaciones de los puntos 1 a 5. La A es punto 1 solo, la B es puntos 1 y 2, la C es puntos 1 y 4, y así sucesivamente hasta la J que es puntos 2, 4 y 5.',
                'alt_text' => 'Tabla de letras A-J en Braille con sus puntos',
                'media_asset_id' => null,
            ]
        );

        // Exercise for Lesson 2
        Exercise::updateOrCreate(
            ['lesson_id' => $brailleLesson2->id, 'position' => 1],
            [
                'type' => 'match',
                'prompt' => 'Empareja la letra con su patrón de puntos',
                'payload' => json_encode(['matches' => ['A' => '1', 'B' => '12', 'C' => '14', 'D' => '145', 'E' => '15', 'F' => '124', 'G' => '1245', 'H' => '125', 'I' => '24', 'J' => '245']]),
                'xp_reward' => 5,
                'hint' => 'Las letras A-J usan solo los puntos 1 a 5 en diferentes combinaciones.',
            ]
        );

        // Unit 2 for Braille course
        $brailleUnit2 = Unit::updateOrCreate(
            ['course_id' => $brailleCourse->id, 'position' => 2],
            ['title' => 'Palabras y frases en Braille']
        );

        // Lesson 3 for Braille Unit 2
        $brailleLesson3 = Lesson::updateOrCreate(
            ['unit_id' => $brailleUnit2->id, 'position' => 1],
            [
                'title' => 'Números en Braille',
                'summary' => 'Los números del 1 al 9 y el signo numeral en Braille',
                'est_minutes' => 4,
                'xp_reward' => 10,
            ]
        );

        // Lesson content for Lesson 3 (text type)
        LessonContent::updateOrCreate(
            ['lesson_id' => $brailleLesson3->id, 'position' => 1],
            [
                'type' => 'text',
                'body' => 'En Braille español, los números se representan usando el signo numeral (puntos 3, 4, 5 y 6) combinado con las letras A-J. El signo numeral indica que los caracteres siguientes son números. Por ejemplo, el número 1 es signo numeral + A, el 2 es signo numeral + B, etc.',
                'alt_text' => 'Explicación de números en Braille con signo numeral',
                'media_asset_id' => null,
            ]
        );

        // Exercise for Lesson 3
        Exercise::updateOrCreate(
            ['lesson_id' => $brailleLesson3->id, 'position' => 1],
            [
                'type' => 'choice',
                'prompt' => '¿Cómo se representa el número 5 en Braille?',
                'payload' => json_encode(['correct' => 0, 'options' => ['signo numeral + E', 'puntos 1-5', 'puntos 1-2-3-4', 'solo punto 5']]),
                'xp_reward' => 5,
                'hint' => 'Los números en Braille usan el signo numeral más las letras A-J.',
            ]
        );

        // Course 2: Sign Language
        $signCourse = Course::updateOrCreate(
            ['slug' => 'sign-language'],
            [
                'title' => 'Lengua de Señas: Alfabeto Dactilológico',
                'description' => 'Curso para aprender el alfabeto dactilológico',
                'language_type' => 'sign_language',
                'variant' => 'español',
                'level' => 'beginner',
                'is_published' => true,
            ]
        );

        // Unit 1 for Sign course
        $signUnit = Unit::updateOrCreate(
            ['course_id' => $signCourse->id, 'position' => 1],
            ['title' => 'Alfabeto Dactilológico']
        );

        // Lesson 1 for Sign Unit
        $signLesson1 = Lesson::updateOrCreate(
            ['unit_id' => $signUnit->id, 'position' => 1],
            [
                'title' => 'A - F',
                'summary' => 'Señas dactilólicas para las letras A través de F',
                'est_minutes' => 3,
                'xp_reward' => 8,
            ]
        );

        // Media asset for Lesson 1 (video)
        $media1 = MediaAsset::updateOrCreate(
            ['path' => '/videos/signa_A_F.webm'],
            [
                'disk' => 'local',
                'mime' => 'video/webm',
                'duration' => 5,
                'alt_text' => 'Seña dactilológica para la letra A',
                'transcript' => 'Seña dactilológica para la letra A',
                'credit' => 'Equipo Conecta',
                'license' => 'CC BY-SA 4.0',
            ]
        );

        LessonContent::updateOrCreate(
            ['lesson_id' => $signLesson1->id, 'position' => 1],
            [
                'type' => 'video',
                'body' => '',
                'media_asset_id' => $media1->id,
                'alt_text' => 'Video de la seña dactilológica para la letra A',
                'transcript' => 'Seña dactilológica para la letra A',
            ]
        );

        // Exercise for Lesson 1
        Exercise::updateOrCreate(
            ['lesson_id' => $signLesson1->id, 'position' => 1],
            [
                'type' => 'sign_to_word',
                'prompt' => '¿Cuál es la letra que se muestra en el video?',
                'payload' => json_encode(['choices' => ['A', 'B', 'C', 'D']]),
                'xp_reward' => 5,
                'hint' => 'Presta atención al movimiento de los dedos en el video.',
            ]
        );

        // Lesson 2 for Sign Unit
        $signLesson2 = Lesson::updateOrCreate(
            ['unit_id' => $signUnit->id, 'position' => 2],
            [
                'title' => 'G - Ñ',
                'summary' => 'Señas dactilólicas para las letras G a Ñ',
                'est_minutes' => 3,
                'xp_reward' => 8,
            ]
        );

        // Media asset for Lesson 2
        $media2 = MediaAsset::updateOrCreate(
            ['path' => '/videos/signa_G_N.webm'],
            [
                'disk' => 'local',
                'mime' => 'video/webm',
                'duration' => 5,
                'alt_text' => 'Seña dactilológica para la letra Ñ',
                'transcript' => 'Seña dactilológica para la letra Ñ',
                'credit' => 'Equipo Conecta',
                'license' => 'CC BY-SA 4.0',
            ]
        );

        LessonContent::updateOrCreate(
            ['lesson_id' => $signLesson2->id, 'position' => 1],
            [
                'type' => 'video',
                'body' => '',
                'media_asset_id' => $media2->id,
                'alt_text' => 'Video de la seña dactilológica para la letra Ñ',
                'transcript' => 'Seña dactilológica para la letra Ñ',
            ]
        );

        // Exercise for Lesson 2
        Exercise::updateOrCreate(
            ['lesson_id' => $signLesson2->id, 'position' => 1],
            [
                'type' => 'sign_to_word',
                'prompt' => '¿Cuál es la letra mostrada?',
                'payload' => json_encode(['choices' => ['E', 'F', 'G', 'Ñ']]),
                'xp_reward' => 5,
                'hint' => 'Observa la posición de las manos en el video.',
            ]
        );

        // Unit 2 for Sign course
        $signUnit2 = Unit::updateOrCreate(
            ['course_id' => $signCourse->id, 'position' => 2],
            ['title' => 'Vocabulario Básico']
        );

        // Lesson 3 for Sign Unit 2
        $signLesson3 = Lesson::updateOrCreate(
            ['unit_id' => $signUnit2->id, 'position' => 1],
            [
                'title' => 'Saludos',
                'summary' => 'Cómo saludar en lengua de señas',
                'est_minutes' => 4,
                'xp_reward' => 12,
            ]
        );

        // Media asset for Lesson 3
        $media3 = MediaAsset::updateOrCreate(
            ['path' => '/videos/saludo.webm'],
            [
                'disk' => 'local',
                'mime' => 'video/webm',
                'duration' => 6,
                'alt_text' => 'Seña de saludo en lengua de señas',
                'transcript' => 'Seña de saludo',
                'credit' => 'Equipo Conecta',
                'license' => 'CC BY-SA 4.0',
            ]
        );

        LessonContent::updateOrCreate(
            ['lesson_id' => $signLesson3->id, 'position' => 1],
            [
                'type' => 'video',
                'body' => '',
                'media_asset_id' => $media3->id,
                'alt_text' => 'Video de la seña de saludo',
                'transcript' => 'Seña de saludo',
            ]
        );

        // Exercise for Lesson 3
        Exercise::updateOrCreate(
            ['lesson_id' => $signLesson3->id, 'position' => 1],
            [
                'type' => 'choice',
                'prompt' => '¿Qué seña corresponde al saludo?',
                'payload' => json_encode(['options' => ['Saludo formal', 'Saludo informal', 'Despedida', 'Agradecimiento']]),
                'xp_reward' => 5,
                'hint' => 'Un saludo typical en señas implica mover las manos hacia adelante y atrás.',
            ]
        );

        // Course 3: Inclusive Communication
        $inclusiveCourse = Course::updateOrCreate(
            ['slug' => 'inclusive-communication'],
            [
                'title' => 'Comunicación Inclusiva',
                'description' => 'Cómo comunicarse respetuosamente con personas ciegas o sordas',
                'language_type' => 'inclusive_communication',
                'level' => 'beginner',
                'is_published' => true,
            ]
        );

        // Unit 1 for Inclusive course
        $inclusiveUnit = Unit::updateOrCreate(
            ['course_id' => $inclusiveCourse->id, 'position' => 1],
            ['title' => 'Terminología Respetuosa']
        );

        // Lesson 1 for Inclusive Unit
        $inclusiveLesson1 = Lesson::updateOrCreate(
            ['unit_id' => $inclusiveUnit->id, 'position' => 1],
            [
                'title' => 'Cómo dirigirse a una persona con discapacidad visual',
                'summary' => 'Directrices básicas para una comunicación respetuosa',
                'est_minutes' => 5,
                'xp_reward' => 10,
            ]
        );

        // Lesson content for Lesson 1 (text type)
        LessonContent::updateOrCreate(
            ['lesson_id' => $inclusiveLesson1->id, 'position' => 1],
            [
                'type' => 'text',
                'body' => 'Al dirigirse a una persona con discapacidad visual, es importante: identificar siempre presentándose con tu nombre, hablar en tono normal (no gritar), indicar cuando te vas a retirar de la conversación, y ofrecer ayuda sin asumir lo que la persona necesita.',
                'alt_text' => 'Directrices de comunicación con personas ciegas',
                'media_asset_id' => null,
            ]
        );

        // Exercise for Lesson 1
        Exercise::updateOrCreate(
            ['lesson_id' => $inclusiveLesson1->id, 'position' => 1],
            [
                'type' => 'choice',
                'prompt' => '¿Cuál es la práctica incorrecta al saludar a una persona ciega?',
                'payload' => json_encode(['correct' => 1, 'options' => ['Presentarte con tu nombre', 'Gritar al hablar', 'Ofrecer ayuda', 'Indicar cuando te vas']]),
                'xp_reward' => 5,
                'hint' => 'Gritar no es necesario y puede resultar incómodo.',
            ]
        );

        // Lesson 2 for Inclusive Unit
        $inclusiveLesson2 = Lesson::updateOrCreate(
            ['unit_id' => $inclusiveUnit->id, 'position' => 2],
            [
                'title' => 'Cómo dirigirse a una persona con discapacidad auditiva',
                'summary' => 'Directrices básicas para una comunicación respetuosa',
                'est_minutes' => 5,
                'xp_reward' => 10,
            ]
        );

        // Lesson content for Lesson 2 (text type)
        LessonContent::updateOrCreate(
            ['lesson_id' => $inclusiveLesson2->id, 'position' => 1],
            [
                'type' => 'text',
                'body' => 'Al comunicarte con una persona con discapacidad auditiva: mantén una postura visual clara, habla claramente sin exagerar los movimientos de boca, utiliza gestos complementarios, y considera el uso de escritura si la persona lo usa. Evita tapar tu boca o rostro con las manos.',
                'alt_text' => 'Directrices de comunicación con personas sordas',
                'media_asset_id' => null,
            ]
        );

        // Exercise for Lesson 2
        Exercise::updateOrCreate(
            ['lesson_id' => $inclusiveLesson2->id, 'position' => 1],
            [
                'type' => 'choice',
                'prompt' => '¿Cuál es la práctica incorrecta al hablar con una persona sorda?',
                'payload' => json_encode(['correct' => 1, 'options' => ['Hablar claramente', 'Tapar la boca', 'Usar gestos', 'Mantener contacto visual']]),
                'xp_reward' => 5,
                'hint' => 'Tapar la boca impide leer los labios.',
            ]
        );

        // Unit 2 for Inclusive course
        $inclusiveUnit2 = Unit::updateOrCreate(
            ['course_id' => $inclusiveCourse->id, 'position' => 2],
            ['title' => 'Errores Comunes']
        );

        // Lesson 3 for Inclusive Unit 2
        $inclusiveLesson3 = Lesson::updateOrCreate(
            ['unit_id' => $inclusiveUnit2->id, 'position' => 1],
            [
                'title' => 'Lectura Fácil',
                'summary' => 'Principios para crear contenido accesible',
                'est_minutes' => 4,
                'xp_reward' => 8,
            ]
        );

        // Lesson content for Lesson 3 (text type)
        LessonContent::updateOrCreate(
            ['lesson_id' => $inclusiveLesson3->id, 'position' => 1],
            [
                'type' => 'text',
                'body' => 'El contenido en formato "Lectura Fácil" utiliza: lenguaje claro y directo, oraciones cortas, vocabulario común, evitar jerga técnica, y acompañar de ilustraciones cuando sea posible. Este formato beneficia no solo a personas con discapacidad intelectual, sino a toda la población.',
                'alt_text' => 'Ilustración sobre principios de lectura fácil',
                'media_asset_id' => null,
            ]
        );

        // Exercise for Lesson 3
        Exercise::updateOrCreate(
            ['lesson_id' => $inclusiveLesson3->id, 'position' => 1],
            [
                'type' => 'choice',
                'prompt' => '¿Cuál de estos es un principio de Lectura Fácil?',
                'payload' => json_encode(['correct' => 2, 'options' => ['Frases largas y complejas', 'Vocabulario técnico sin explicar', 'Oraciones cortas y claras', 'Jerga especializada']]),
                'xp_reward' => 5,
                'hint' => 'La Lectura Fácil busca la máxima claridad posible.',
            ]
        );
    }
}
