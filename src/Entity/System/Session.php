<?php

namespace App\Entity\System;

use App\Entity\BaseEntity;
use App\Entity\tMetadata;
use App\Repository\System\SessionRepository;
use App\Util\ApiNoCreateUpdate;
use App\Util\ApiNoShow;
use App\Util\ApiNoUpdate;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\ORM\Mapping\Table;

#[ORM\Entity(repositoryClass: SessionRepository::class)]
#[Table(name: 't_session')]
class Session extends BaseEntity
{
    use tMetadata;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    protected ?int $id = null;

    /*
        1 - aplikacja OSP przeglądarka; 2 - OSP mobile
    */
    public static array $appTypes = [1,2];

    #[ORM\Column(length: 255)]
    #[ApiNoCreateUpdate]
    private ?string $token = null;

    #[ORM\ManyToOne(fetch:'EAGER', inversedBy: 'sessions')]
    #[ORM\JoinColumn(nullable: false, name: 'user_id')]
    private ?User $user = null;

    #[ORM\Column]
    #[ApiNoUpdate]  #[ApiNoShow]
    private ?int $app_type = 1;

    #[ORM\Column]
    #[ApiNoCreateUpdate]
    private ?int $time_valid = null;

    #[ORM\ManyToOne(fetch: 'EAGER')]
    private ?Jednostka $jednostka = null;//do jakiej jednostki jestemy zalogowani

    #[ORM\Column(nullable: true)]
    #[ApiNoCreateUpdate]
    private ?bool $is_active_license = null;


    protected function getClass() { return Session::class; }

    public function getToken(): ?string
    {
        return $this->token;
    }

    public function setToken(string $userEmail): static
    {
        $this->token = sha1($userEmail . 'ŁJFdjf09*&(*&^@GSG' . $this->app_type . time());

        return $this;
    }

    public function getUser(): ?User
    {
        return $this->user;
    }

    public function setUser(?User $user): static
    {
        $this->user = $user;

        return $this;
    }

    public function getAppType(): ?int
    {
        return $this->app_type;
    }

    public function isOnBrowser(): bool { return $this->app_type == 1; }

    public function isOnMobile(): bool { return $this->app_type == 2; }

    public function setAppType(int $appType): static
    {
        if(!in_array($appType, self::$appTypes)) {
            $appType = self::$appTypes[0];
        }
        $this->app_type = $appType;

        return $this;
    }

    public function getTimeValid(): ?int
    {
        return $this->time_valid;
    }

    public function setTimeValid(int $time_valid): static
    {
        $this->time_valid = $time_valid;

        return $this;
    }

    public function isValid(): bool {
        return $this->time_valid > time();
    }

    public function updateValidity(int $time = 15) {
        $this->time_valid = time() + $time * 60;
    }

    public function asArray(bool $full = true ):array {
        $res =  parent::asArray( $full );

        unset( $res['id'] );
        unset( $res['date_created'] );
        unset( $res['date_edited'] );

        $res['jednostka_id'] = $this->jednostka?->getId();

        return $res;
    }

    public function getJednostka(): ?Jednostka
    {
        return $this->jednostka;
    }

    public function setJednostka(?Jednostka $jednostka): static
    {
        $this->jednostka = $jednostka;

        return $this;
    }

    public function getIsActiveLicense(): ?bool
    {
        return $this->is_active_license;
    }

    public function setIsActiveLicense(?bool $is_active_license): static
    {
        $this->is_active_license = $is_active_license;

        return $this;
    }
}
