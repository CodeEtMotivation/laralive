<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Post;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Rule;

class PostManager extends Component
{
    public $posts;
    
    // Propriétés pour le formulaire
    #[Rule('required|min:3')]
    public $title = '';

    #[Rule('required|min:10')]
    public $content = '';

    public $postId = null;
    public $isOpen = false; // Pour gérer l'ouverture du Modal

    // Charge les posts
    public function mount()
    {
        // Pour l'exemple, si vous n'êtes pas connecté, on prend le premier user
        // Dans une vraie app, utilisez Auth::login() ou middleware auth
        if(!Auth::check()) {
            $user = User::first() ?? User::factory()->create();
            Auth::login($user);
        }
        
        $this->posts = Post::all();
    }

    public function render()
    {
        // Rafraichir la liste à chaque rendu
        $this->posts = Post::latest()->get(); 
        return view('livewire.post-manager');
    }

    // Ouvrir le modal
    public function openModal()
    {
        $this->resetValidation();
        $this->isOpen = true;
    }

    // Fermer le modal et reset les champs
    public function closeModal()
    {
        $this->isOpen = false;
        $this->reset(['title', 'content', 'postId']);
    }

    // Création ou Mise à jour
    public function save()
    {
        $this->validate();

        Post::updateOrCreate(
            ['id' => $this->postId],
            [
                'title' => $this->title,
                'content' => $this->content,
                'user_id' => Auth::id()
            ]
        );

        $action = $this->postId ? 'modifié' : 'créé';
        
        $this->closeModal();
        
        // Envoi de l'événement pour le Toast
        $this->dispatch('notify', message: "Post $action avec succès !");
    }

    // Charger les données pour l'édition
    public function edit($id)
    {
        $post = Post::findOrFail($id);
        $this->postId = $post->id;
        $this->title = $post->title;
        $this->content = $post->content;
        
        $this->openModal();
    }

    // Suppression
    public function delete($id)
    {
        Post::find($id)->delete();
        $this->dispatch('notify', message: "Post supprimé avec succès !");
    }
}