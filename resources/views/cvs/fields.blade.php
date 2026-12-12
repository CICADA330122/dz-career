<input name="title" value="{{ $section->title ?? '' }}" placeholder="Titre (diplôme, poste, compétence…)" maxlength="150" required class="w-full border-gray-300 rounded-md">
<input name="content[place]" value="{{ $section->content['place'] ?? '' }}" placeholder="École, entreprise ou niveau" class="w-full border-gray-300 rounded-md">
<input name="content[period]" value="{{ $section->content['period'] ?? '' }}" placeholder="Période (ex. 2024 - 2026)" class="w-full border-gray-300 rounded-md">
<textarea name="content[description]" rows="3" placeholder="Description (facultative)" class="w-full border-gray-300 rounded-md">{{ $section->content['description'] ?? '' }}</textarea>
