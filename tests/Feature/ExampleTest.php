<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    // Alamat utama dialihkan ke beranda, dan tamu yang belum login diarahkan ke halaman login
    public function test_halaman_awal_mengarahkan_tamu_ke_login(): void
    {
        $this->get('/')->assertRedirect();

        $this->get('/beranda')->assertRedirect('/login');
    }
}
