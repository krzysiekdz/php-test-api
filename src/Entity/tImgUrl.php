<?php 

namespace App\Entity;

use App\Util\ApiShow;

trait tImgUrl {

    #[ApiShow]
    protected string $img_url = '';

    #[ApiShow]
    protected string $img_url_thumb = '';
   
    public function getImgUrl(): ?string
    {
        return $this->img_url;
    }

    public function setImgUrl(string $img_url): static
    {
        $this->img_url = $img_url;

        return $this;
    }

    public function getImgUrlThumb(): ?string
    {
        return $this->img_url_thumb;
    }

    public function setImgUrlThumb(string $img_url_thumb): static
    {
        $this->img_url_thumb = $img_url_thumb;

        return $this;
    }
    
}