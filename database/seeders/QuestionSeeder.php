<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Question;
use App\Models\Quiz;

class QuestionSeeder extends Seeder
{
    public function run(): void
    {
        // Pobierz wszystkie quizy
        $quizzes = Quiz::all();
        
        if ($quizzes->isEmpty()) {
            $this->command->warn('Najpierw uruchom QuizSeeder!');
            return;
        }
        
        foreach ($quizzes as $quiz) {
            $this->createQuestionsForQuiz($quiz);
        }
        
        $this->command->info('Pytania zostały pomyślnie dodane.');
    }
    
    private function createQuestionsForQuiz($quiz)
    {
        $questions = [];
        
        if ($quiz->title == 'Podstawy programowania') {
            $questions = [
                [
                    'question_text' => 'Co to jest zmienna w programowaniu?',
                    'question_type' => 'single',
                    'points' => 10,
                    'order' => 1,
                ],
                [
                    'question_text' => 'Które języki programowania są obiektowe?',
                    'question_type' => 'multiple',
                    'points' => 15,
                    'order' => 2,
                ],
                [
                    'question_text' => 'Do czego służy operator if?',
                    'question_type' => 'single',
                    'points' => 10,
                    'order' => 3,
                ],
                [
                    'question_text' => 'Czym jest pętla w programowaniu?',
                    'question_type' => 'single',
                    'points' => 10,
                    'order' => 4,
                ],
                [
                    'question_text' => 'Które z poniższych są typami danych?',
                    'question_type' => 'multiple',
                    'points' => 15,
                    'order' => 5,
                ],
            ];
        } elseif ($quiz->title == 'Historia Polski') {
            $questions = [
                [
                    'question_text' => 'W którym roku miała miejsce bitwa pod Grunwaldem?',
                    'question_type' => 'single',
                    'points' => 15,
                    'order' => 1,
                ],
                [
                    'question_text' => 'Kto był pierwszym królem Polski?',
                    'question_type' => 'single',
                    'points' => 10,
                    'order' => 2,
                ],
                [
                    'question_text' => 'Kiedy Polska odzyskała niepodległość po I wojnie światowej?',
                    'question_type' => 'single',
                    'points' => 10,
                    'order' => 3,
                ],
                [
                    'question_text' => 'Które z tych wydarzeń miały miejsce w XX wieku?',
                    'question_type' => 'multiple',
                    'points' => 20,
                    'order' => 4,
                ],
            ];
        } elseif ($quiz->title == 'Matematyka podstawowa') {
            $questions = [
                [
                    'question_text' => 'Ile wynosi 7 × 8?',
                    'question_type' => 'single',
                    'points' => 5,
                    'order' => 1,
                ],
                [
                    'question_text' => 'Jakie są pierwiastki równania x² - 5x + 6 = 0?',
                    'question_type' => 'multiple',
                    'points' => 15,
                    'order' => 2,
                ],
                [
                    'question_text' => 'Czym jest liczba π (pi)?',
                    'question_type' => 'single',
                    'points' => 10,
                    'order' => 3,
                ],
            ];
        } else {
            // Ogólne pytania dla pozostałych quizów
            $questions = [
                [
                    'question_text' => 'Pierwsze pytanie w quizie "' . $quiz->title . '"',
                    'question_type' => 'single',
                    'points' => 10,
                    'order' => 1,
                ],
                [
                    'question_text' => 'Drugie pytanie w quizie "' . $quiz->title . '"',
                    'question_type' => 'single',
                    'points' => 10,
                    'order' => 2,
                ],
                [
                    'question_text' => 'Trzecie pytanie w quizie "' . $quiz->title . '"',
                    'question_type' => 'multiple',
                    'points' => 15,
                    'order' => 3,
                ],
            ];
        }
        
        foreach ($questions as $questionData) {
            $question = Question::create(array_merge($questionData, [
                'quiz_id' => $quiz->id,
            ]));
            
            // Dodaj opcje odpowiedzi dla każdego pytania
            $this->createOptionsForQuestion($question, $quiz->title);
        }
    }
    
    private function createOptionsForQuestion($question, $quizTitle)
    {
        if ($quizTitle == 'Podstawy programowania') {
            if ($question->order == 1) {
                // Pytanie o zmienną
                $question->options()->createMany([
                    ['option_text' => 'Miejsce w pamięci do przechowywania danych', 'is_correct' => true, 'order' => 1],
                    ['option_text' => 'Typ danych', 'is_correct' => false, 'order' => 2],
                    ['option_text' => 'Funkcja', 'is_correct' => false, 'order' => 3],
                    ['option_text' => 'Pętla', 'is_correct' => false, 'order' => 4],
                ]);
            } elseif ($question->order == 2) {
                // Pytanie o języki OOP
                $question->options()->createMany([
                    ['option_text' => 'Java', 'is_correct' => true, 'order' => 1],
                    ['option_text' => 'Python', 'is_correct' => true, 'order' => 2],
                    ['option_text' => 'C++', 'is_correct' => true, 'order' => 3],
                    ['option_text' => 'HTML', 'is_correct' => false, 'order' => 4],
                    ['option_text' => 'CSS', 'is_correct' => false, 'order' => 5],
                ]);
            } elseif ($question->order == 3) {
                // Pytanie o operator if
                $question->options()->createMany([
                    ['option_text' => 'Do podejmowania decyzji w kodzie', 'is_correct' => true, 'order' => 1],
                    ['option_text' => 'Do tworzenia pętli', 'is_correct' => false, 'order' => 2],
                    ['option_text' => 'Do definiowania zmiennych', 'is_correct' => false, 'order' => 3],
                    ['option_text' => 'Do obsługi błędów', 'is_correct' => false, 'order' => 4],
                ]);
            } elseif ($question->order == 4) {
                // Pytanie o pętle
                $question->options()->createMany([
                    ['option_text' => 'Konstrukcja do powtarzania bloku kodu', 'is_correct' => true, 'order' => 1],
                    ['option_text' => 'Typ danych', 'is_correct' => false, 'order' => 2],
                    ['option_text' => 'Operator logiczny', 'is_correct' => false, 'order' => 3],
                    ['option_text' => 'Metoda sortowania', 'is_correct' => false, 'order' => 4],
                ]);
            } elseif ($question->order == 5) {
                // Pytanie o typy danych
                $question->options()->createMany([
                    ['option_text' => 'Integer (całkowity)', 'is_correct' => true, 'order' => 1],
                    ['option_text' => 'String (tekstowy)', 'is_correct' => true, 'order' => 2],
                    ['option_text' => 'Boolean (logiczny)', 'is_correct' => true, 'order' => 3],
                    ['option_text' => 'Funkcja', 'is_correct' => false, 'order' => 4],
                    ['option_text' => 'Pętla', 'is_correct' => false, 'order' => 5],
                ]);
            }
        } elseif ($quizTitle == 'Historia Polski') {
            if ($question->order == 1) {
                // Bitwa pod Grunwaldem
                $question->options()->createMany([
                    ['option_text' => '1410', 'is_correct' => true, 'order' => 1],
                    ['option_text' => '1385', 'is_correct' => false, 'order' => 2],
                    ['option_text' => '1525', 'is_correct' => false, 'order' => 3],
                    ['option_text' => '1683', 'is_correct' => false, 'order' => 4],
                ]);
            } elseif ($question->order == 2) {
                // Pierwszy król Polski
                $question->options()->createMany([
                    ['option_text' => 'Bolesław Chrobry', 'is_correct' => true, 'order' => 1],
                    ['option_text' => 'Mieszko I', 'is_correct' => false, 'order' => 2],
                    ['option_text' => 'Władysław Jagiełło', 'is_correct' => false, 'order' => 3],
                    ['option_text' => 'Kazimierz Wielki', 'is_correct' => false, 'order' => 4],
                ]);
            } elseif ($question->order == 3) {
                // Odzyskanie niepodległości
                $question->options()->createMany([
                    ['option_text' => '1918', 'is_correct' => true, 'order' => 1],
                    ['option_text' => '1914', 'is_correct' => false, 'order' => 2],
                    ['option_text' => '1920', 'is_correct' => false, 'order' => 3],
                    ['option_text' => '1939', 'is_correct' => false, 'order' => 4],
                ]);
            } elseif ($question->order == 4) {
                // Wydarzenia XX wieku
                $question->options()->createMany([
                    ['option_text' => 'Powstanie warszawskie (1944)', 'is_correct' => true, 'order' => 1],
                    ['option_text' => 'Okrągły stół (1989)', 'is_correct' => true, 'order' => 2],
                    ['option_text' => 'Bitwa pod Grunwaldem (1410)', 'is_correct' => false, 'order' => 3],
                    ['option_text' => 'Chrzest Polski (966)', 'is_correct' => false, 'order' => 4],
                    ['option_text' => 'Wejście do UE (2004)', 'is_correct' => true, 'order' => 5],
                ]);
            }
        } elseif ($quizTitle == 'Matematyka podstawowa') {
            if ($question->order == 1) {
                // Mnożenie
                $question->options()->createMany([
                    ['option_text' => '56', 'is_correct' => true, 'order' => 1],
                    ['option_text' => '64', 'is_correct' => false, 'order' => 2],
                    ['option_text' => '48', 'is_correct' => false, 'order' => 3],
                    ['option_text' => '54', 'is_correct' => false, 'order' => 4],
                ]);
            } elseif ($question->order == 2) {
                // Równanie kwadratowe
                $question->options()->createMany([
                    ['option_text' => '2', 'is_correct' => true, 'order' => 1],
                    ['option_text' => '3', 'is_correct' => true, 'order' => 2],
                    ['option_text' => '1', 'is_correct' => false, 'order' => 3],
                    ['option_text' => '6', 'is_correct' => false, 'order' => 4],
                    ['option_text' => '-2', 'is_correct' => false, 'order' => 5],
                ]);
            } elseif ($question->order == 3) {
                // Liczba pi
                $question->options()->createMany([
                    ['option_text' => 'Stosunek obwodu koła do jego średnicy', 'is_correct' => true, 'order' => 1],
                    ['option_text' => 'Liczba pierwsza', 'is_correct' => false, 'order' => 2],
                    ['option_text' => 'Podstawa logarytmu naturalnego', 'is_correct' => false, 'order' => 3],
                    ['option_text' => 'Wartość sinusa 90 stopni', 'is_correct' => false, 'order' => 4],
                ]);
            }
        } else {
            // Ogólne opcje odpowiedzi
            $question->options()->createMany([
                ['option_text' => 'Poprawna odpowiedź', 'is_correct' => true, 'order' => 1],
                ['option_text' => 'Niepoprawna odpowiedź 1', 'is_correct' => false, 'order' => 2],
                ['option_text' => 'Niepoprawna odpowiedź 2', 'is_correct' => false, 'order' => 3],
                ['option_text' => 'Niepoprawna odpowiedź 3', 'is_correct' => false, 'order' => 4],
            ]);
        }
    }
}