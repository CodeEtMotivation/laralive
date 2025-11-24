<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $post->title }}</title>
    <style>
        body { font-family: 'Times New Roman', serif; line-height: 1.6; color: #333; }
        .header { border-bottom: 2px solid #000; padding-bottom: 10px; margin-bottom: 20px; }
        .title { font-size: 24px; font-weight: bold; color: #000; margin: 0; }
        .meta { font-size: 12px; color: #555; text-align: right; margin-top: 5px; }
        .content { font-size: 14px; text-align: justify; margin-bottom: 50px; }
        .footer { position: fixed; bottom: 0; left: 0; right: 0; height: 30px; font-size: 10px; text-align: center; color: #999; border-top: 1px solid #ddd; padding-top: 10px; }
    </style>
</head>
<body>

    <div class="header">
        <h1 class="title">{{ $post->title }}</h1>
        <div class="meta">
            Auteur : {{ $post->user->name }} <br>
            Date : {{ $post->created_at->format('d/m/Y') }}
        </div>
    </div>

    <div class="content">
        <!-- nl2br permet de garder les sauts de lignes du texte -->
        {!! nl2br(e($post->content)) !!}
    </div>

    <div class="footer">
        Document généré le {{ date('d/m/Y H:i') }} | ID: {{ $post->id }}
    </div>

</body>
</html>