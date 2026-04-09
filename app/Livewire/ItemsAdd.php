<?php

namespace App\Livewire;

use App\Models\Item;
use Livewire\Component;
use App\Jobs\ResizeImage;
use Livewire\Attributes\Validate;
use App\Jobs\GoogleVisionLabelImage;
use App\Jobs\GoogleVisionSafeSearch;
use App\Jobs\RemoveFaces;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Livewire\Features\SupportFileUploads\WithFileUploads;

class ItemsAdd extends Component
{
    use WithFileUploads;

    #[Validate]
    public $title;
    #[Validate]
    public $description;
    #[Validate]
    public $price;
    #[Validate]
    public $category;
    public $item;
    //Immagini articolo
    public $images=[];
    public $temporary_images;







    //Regole di validazione
    protected function rules()
    {
        return [
            'title' => 'required|min:2|max:150',
            'description' => 'required|min:10|max:500',
            'price' => 'required|numeric',
            'category' => 'required|exists:categories,id'
        ];
    }

    //Messaggi di errore custom

    public function messages()
    {
        return [
           '*required' => 'Il campo :attribute è obbligatorio',
           '*min' => 'Il campo :attribute deve essere di almeno :min caratteri',
              '*max' => 'Il campo :attribute deve essere di massimo :max caratteri',
                '*numeric' => 'Il campo :attribute deve essere un numero',

        ];
    }

    //Salvataggio dati nel db

    public function saveItem()
    {
        $this->validate();


       $this->item= Item::create([
            'title' => $this->title,
            'description' => $this->description,
            'price' => $this->price,
            'user_id' => Auth::id(),
            'category_id' => $this->category,
        ]);

        //Salvataggio immagini
        if(count($this->images)>0){
            foreach($this->images as $image){
                $newFileName = "items/{$this->item->id}";
                $newImage = $this->item->images()->create(['path' => $image->store($newFileName, 'public')]);

                // dispatch(new ResizeImage($newImage->path, 300, 300));
                // dispatch(new GoogleVisionSafeSearch($newImage->id));
                // dispatch(new GoogleVisionLabelImage($newImage->id));

                RemoveFaces::withChain([
                    new ResizeImage($newImage->path, 300, 300),
                    new GoogleVisionSafeSearch($newImage->id),
                    new GoogleVisionLabelImage($newImage->id),
                ])->dispatch($newImage->id);

               
            }
            File::deleteDirectory(storage_path('/app/livewire-tmp'));
        }

        // Optionally, you can reset the form fields
        $this->reset(['title', 'description', 'price', 'category', 'images']);

        // Optionally, you can add a flash message or redirect
        session()->flash('message', 'Articolo aggiunto.');
    }

    //Images
    public function updatedTemporaryImages()
    {
        if($this->validate([
            'temporary_images.*' => 'image|max:1024', // 1MB Max
            'temporary_images' => 'max:6'
        ])){
           foreach($this->temporary_images as $image){
               $this->images[] = $image;
           }
        }
    }

    public function removeImage($key)
    {
       if(in_array($key, array_keys($this->images))){
           unset($this->images[$key]);
       }
    }





    public function render()
    {
        return view('livewire.items-add');
    }
}
