<x-default-layout>

    <div class="container">
        <h1>{{ $form->title }}</h1>
        <p>{{ $form->description }}</p>

        <h3>Kuisioner / Pertanyaan</h3>

        @php $fields = $form->fields ?? []; @endphp
        <p class="text-muted">Kolom di bawah menunjukkan daftar pertanyaan yang akan dilihat responden. Penjelasan singkat:
            <strong>Pertanyaan</strong> = teks yang muncul untuk responden; <strong>Tipe</strong> = bentuk input yang diisi (Teks, Area Teks, Angka); <strong>Kunci (unik)</strong> = nama singkat tanpa spasi yang digunakan untuk menyimpan jawaban.
        </p>
        @if(is_array($fields) && count($fields))
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th style="width:50px">#</th>
                        <th>Pertanyaan</th>
                        <th style="width:140px">Tipe</th>
                        <th>Kunci (unik)</th>
                        <th style="width:220px">Pratinjau (contoh)</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($fields as $i => $f)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>{{ $f['label'] ?? '-' }}</td>
                        @php
                        $type = $f['type'] ?? 'text';
                        $typeLabel = $type === 'textarea' ? 'Area Teks' : ($type === 'number' ? 'Angka' : 'Teks');
                        @endphp
                        <td><span class="badge bg-light text-dark">{{ $typeLabel }}</span></td>
                        <td>{{ $f['name'] ?? '-' }}</td>
                        <td>
                            @if($type === 'textarea')
                            <textarea class="form-control" disabled rows="2" placeholder="Contoh jawaban"></textarea>
                            @elseif($type === 'number')
                            <input class="form-control" type="number" disabled placeholder="Contoh: 123">
                            @else
                            <input class="form-control" type="text" disabled placeholder="Contoh: Tulis jawaban di sini">
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="alert alert-secondary">Belum ada fields yang didefinisikan untuk form ini.</div>
        @endif

        <a href="{{ route('forms.answer', $form) }}" class="btn btn-success">Jawab</a>
        <a href="{{ route('forms.responses', $form) }}" class="btn btn-secondary">Lihat Jawaban</a>
    </div>
</x-default-layout>