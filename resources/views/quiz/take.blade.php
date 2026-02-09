<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Take Quiz: {{ $quiz->title }} - Quiz LMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="{{ route('quizzes.list') }}"><i class="fas fa-graduation-cap me-2"></i>Quiz LMS</a>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="row">
            <div class="col-md-10 offset-md-1">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-1"><i class="fas fa-clipboard-question me-2"></i>{{ $quiz->title }}</h4>
                        @if($quiz->description)
                            <p class="mb-0 small">{{ $quiz->description }}</p>
                        @endif
                    </div>
                    <div class="card-body">
                        @if($quiz->questions->count() > 0)
                            <form action="{{ route('quizzes.submit', $quiz->id) }}" method="POST">
                                @csrf

                                @foreach($quiz->questions as $index => $question)
                                    <div class="card mb-4">
                                        <div class="card-header bg-light">
                                            <h5 class="mb-0">Question {{ $index + 1 }}</h5>
                                        </div>
                                        <div class="card-body">
                                            <p class="fw-bold">{{ $question->question_text }}</p>
                                            
                                            <div class="mb-0">
                                                <label for="answer_{{ $question->id }}" class="form-label">Your Answer:</label>
                                                <textarea class="form-control @error('answers.'.$question->id) is-invalid @enderror" 
                                                          id="answer_{{ $question->id }}" 
                                                          name="answers[{{ $question->id }}]" 
                                                          rows="6" 
                                                          required
                                                          placeholder="Write your answer here...">{{ old('answers.'.$question->id) }}</textarea>
                                                @error('answers.'.$question->id)
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                @endforeach

                                <div class="d-flex justify-content-between mt-4">
                                    <a href="{{ route('quizzes.list') }}" class="btn btn-secondary">
                                        <i class="fas fa-arrow-left me-1"></i>Cancel
                                    </a>
                                    <button type="submit" class="btn btn-success btn-lg" onclick="return confirm('Are you sure you want to submit your answers? You cannot change them after submission.')">
                                        <i class="fas fa-paper-plane me-2"></i>Submit Answers
                                    </button>
                                </div>
                            </form>
                        @else
                            <div class="alert alert-warning">
                                <i class="fas fa-exclamation-triangle me-2"></i>This quiz has no questions yet.
                            </div>
                            <a href="{{ route('quizzes.list') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left me-1"></i>Back to Quiz List
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
