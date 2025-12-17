<h1>{{ $quiz['title'] }}</h1>

<h3>Pytania:</h3>
<ul>
@foreach($quiz['questions'] as $question)
    <li>{{ $question['text'] }}</li>
@endforeach
</ul>
