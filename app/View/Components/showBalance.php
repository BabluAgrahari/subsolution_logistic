<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use App\Libraries\Wallet\Wallet;
use Illuminate\Support\Facades\Auth;

class showBalance extends Component
{
    /**
     * Create a new component instance.
     */
    public $userId;
    public function __construct($userId = null)
    {
        $this->userId = $userId??Auth::user()->_id;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        // $wallet = new Wallet();
        // $result =$wallet->getWallet($this->userId);
        $data = ['balance'=>$result['balance']??100];
        return view('components.show-balance',$data);
    }
}
