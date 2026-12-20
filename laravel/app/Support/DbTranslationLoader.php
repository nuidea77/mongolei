<?php

namespace App\Support;

use App\Models\UiString;
use Illuminate\Contracts\Translation\Loader;
use Throwable;

/** the lang/*.json texts with the changes made in the admin (UI texts) on top */
class DbTranslationLoader implements Loader
{
    public function __construct(protected Loader $inner) {}

    public function load($locale, $group, $namespace = null)
    {
        $lines = $this->inner->load($locale, $group, $namespace);
        if ($group === '*' && $namespace === '*') {
            try {
                $lines = array_merge($lines, UiString::overrides()[$locale] ?? []);
            } catch (Throwable) {
                // no database yet (fresh install): the file texts are enough
            }
        }

        return $lines;
    }

    public function addNamespace($namespace, $hint)
    {
        $this->inner->addNamespace($namespace, $hint);
    }

    public function addJsonPath($path)
    {
        $this->inner->addJsonPath($path);
    }

    public function namespaces()
    {
        return $this->inner->namespaces();
    }
}
