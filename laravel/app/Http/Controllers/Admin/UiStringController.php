<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\UiString;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class UiStringController extends Controller
{
    protected function file(string $locale): array
    {
        $path = lang_path($locale.'.json');

        return is_file($path) ? (json_decode(file_get_contents($path), true) ?: []) : [];
    }

    public function index(Request $request)
    {
        $de = $this->file('de');
        $ko = $this->file('ko');
        $overrides = UiString::query()->get()->keyBy('key');
        $q = mb_strtolower(trim((string) $request->query('q')));
        $only = $request->query('filter') === 'changed';

        $rows = [];
        foreach (array_keys($de + $ko) as $key) {
            $o = $overrides[$key] ?? null;
            $row = [
                'key' => (string) $key,
                'file' => ['en' => (string) $key, 'de' => (string) ($de[$key] ?? ''), 'ko' => (string) ($ko[$key] ?? '')],
                'db' => ['en' => (string) ($o->en ?? ''), 'de' => (string) ($o->de ?? ''), 'ko' => (string) ($o->ko ?? '')],
            ];
            if ($only && ! $o) {
                continue;
            }
            if ($q !== '' && ! str_contains(mb_strtolower(implode("\n", [...array_values($row['file']), ...array_values($row['db'])])), $q)) {
                continue;
            }
            $rows[] = $row;
        }

        $per = 40;
        $page = max(1, (int) $request->query('page', 1));
        $paginator = new LengthAwarePaginator(array_slice($rows, ($page - 1) * $per, $per), count($rows), $per, $page, [
            'path' => $request->url(), 'query' => $request->query(),
        ]);

        return view('admin.ui-strings.index', ['rows' => $paginator, 'q' => $request->query('q'), 'only' => $only, 'changedCount' => $overrides->count()]);
    }

    public function update(Request $request)
    {
        $request->validate(['rows' => ['nullable', 'array'], 'rows.*.key' => ['required', 'string', 'max:500']]);
        $changed = 0;

        foreach ((array) $request->input('rows', []) as $r) {
            $key = (string) $r['key'];
            $vals = [];
            foreach (['en', 'de', 'ko'] as $l) {
                $vals[$l] = trim((string) ($r[$l] ?? ''));
            }
            $existing = UiString::query()->where('key', $key)->first();

            if (implode('', $vals) === '') {
                if ($existing) {
                    $existing->delete();
                    $changed++;
                }

                continue;
            }
            $vals = array_map(fn ($v) => $v === '' ? null : $v, $vals);
            if ($existing) {
                if (($existing->en ?: null) === $vals['en'] && ($existing->de ?: null) === $vals['de'] && ($existing->ko ?: null) === $vals['ko']) {
                    continue;
                }
                $existing->update($vals);
            } else {
                UiString::query()->create(['key' => $key] + $vals);
            }
            $changed++;
        }

        return back()->with('success', $changed ? "$changed текст хадгалагдлаа." : 'Өөрчлөлт байхгүй байна.');
    }
}
