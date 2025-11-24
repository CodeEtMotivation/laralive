<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Post;
use Barryvdh\DomPDF\Facade\Pdf; // <--- Import Important

class PostDocument extends Component
{
    public Post $post;

    public function mount(Post $post)
    {
        $this->post = $post;
    }

    // Cette fonction génère et lance le téléchargement
    public function download()
    {
        // On charge une vue spécifique pour le PDF (plus simple, sans Tailwind complexe)
        $pdf = Pdf::loadView('pdf.export', ['post' => $this->post]);

        // On lance le téléchargement avec un nom dynamique
        return response()->streamDownload(function () use ($pdf) {
            echo $pdf->stream();
        }, 'article-' . $this->post->id . '.pdf');
    }

    public function render()
    {
        return view('livewire.post-document');
    }
}