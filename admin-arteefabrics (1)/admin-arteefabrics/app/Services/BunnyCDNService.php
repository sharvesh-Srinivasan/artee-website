<?php

namespace App\Services;

use Bunny\Storage\Client;

class BunnyCDNService
{
    protected $client;
    public function __construct()
    {
        $this->client = new Client(
            bunnyCDNSettings()->storage_password ,
            bunnyCDNSettings()->storage_zone,
            bunnyCDNSettings()->storage_region
        );
    }

    public function upload($file, $folder = '/images/')
    {
        $filename = uniqid() . '.' . $file->getClientOriginalExtension();
        $path = trim($folder, '/') . '/' . $filename;

        $this->client->upload(
            $file->getPathname(), // Local path
            $path                 // Remote path in BunnyCDN
        );

        return rtrim(bunnyCDNSettings()->cdn_url, '/') . '/' . $path;
    }
}
