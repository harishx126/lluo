       @foreach ($threads as $thread)
@include('layouts.forum.forumPartials.thread-card', ['thread' => $thread])
@endforeach
