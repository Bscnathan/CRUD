<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Formulário de Perfil</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-900 text-white p-10">
  <form action="processa_formulario.php" method="POST" enctype="multipart/form-data" class="max-w-4xl mx-auto space-y-12">

    <!-- Seção de Perfil -->
    <section class="border-b border-gray-700 pb-12">
      <h2 class="text-lg font-semibold">Perfil</h2>
      <p class="mt-2 text-sm text-gray-400">As informações abaixo serão públicas — compartilhe com cuidado.</p>

      <div class="mt-8 grid grid-cols-1 sm:grid-cols-6 gap-8">
        <!-- Username -->
        <div class="sm:col-span-4">
          <label for="username" class="block text-sm font-medium">Usuário</label>
          <div class="mt-2 flex items-center bg-white/5 rounded-md pl-3">
            <span class="text-gray-400 text-sm">workcation.com/</span>
            <input type="text" name="username" id="username" placeholder="janesmith"
              class="bg-transparent flex-1 px-2 py-2 text-white placeholder-gray-500 focus:outline-none" required />
          </div>
        </div>

        <!-- Sobre -->
        <div class="col-span-full">
          <label for="about" class="block text-sm font-medium">Sobre</label>
          <textarea id="about" name="about" rows="3"
            class="mt-2 w-full rounded-md bg-white/5 px-3 py-2 text-white placeholder-gray-500 focus:outline-indigo-500"
            placeholder="Escreva algumas linhas sobre você..."></textarea>
        </div>

        <!-- Foto de perfil -->
        <div class="col-span-full">
          <label for="photo" class="block text-sm font-medium">Foto de perfil</label>
          <div class="mt-3 flex items-center gap-4">
            <svg class="w-12 h-12 text-gray-500" fill="currentColor" viewBox="0 0 24 24">
              <path fill-rule="evenodd"
                d="M18.685 19.097A9.723 9.723 0 0 0 21.75 12c0-5.385-4.365-9.75-9.75-9.75S2.25 6.615 2.25 12a9.723 9.723 0 0 0 3.065 7.097A9.716 9.716 0 0 0 12 21.75a9.716 9.716 0 0 0 6.685-2.653Zm-12.54-1.285A7.486 7.486 0 0 1 12 15a7.486 7.486 0 0 1 5.855 2.812A8.224 8.224 0 0 1 12 20.25a8.224 8.224 0 0 1-5.855-2.438ZM15.75 9a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z"
                clip-rule="evenodd" />
            </svg>
            <input type="file" name="photo" id="photo"
              class="block text-sm text-gray-300 file:mr-4 file:py-2 file:px-3 file:rounded-md file:border-0 file:bg-indigo-500 file:text-white hover:file:bg-indigo-600" />
          </div>
        </div>

        <!-- Capa -->
        <div class="col-span-full">
          <label class="block text-sm font-medium">Foto de capa</label>
          <div
            class="mt-3 flex flex-col items-center justify-center rounded-lg border border-dashed border-gray-600 p-8">
            <input type="file" name="cover-photo" id="cover-photo" class="hidden" />
            <label for="cover-photo"
              class="cursor-pointer text-indigo-400 hover:text-indigo-300 font-semibold">Selecione um arquivo</label>
            <p class="mt-1 text-xs text-gray-400">PNG, JPG, GIF até 10MB</p>
          </div>
        </div>
      </div>
    </section>

    <!-- Seção de Informações Pessoais -->
    <section class="border-b border-gray-700 pb-12">
      <h2 class="text-lg font-semibold">Informações Pessoais</h2>
      <p class="mt-2 text-sm text-gray-400">Use um endereço onde possa receber correspondência.</p>

      <div class="mt-8 grid grid-cols-1 sm:grid-cols-6 gap-8">
        <div class="sm:col-span-3">
          <label for="first-name" class="block text-sm font-medium">Nome</label>
          <input id="first-name" name="first-name" type="text" autocomplete="given-name"
            class="mt-2 w-full rounded-md bg-white/5 px-3 py-2 text-white placeholder-gray-500 focus:outline-indigo-500" />
        </div>

        <div class="sm:col-span-3">
          <label for="last-name" class="block text-sm font-medium">Sobrenome</label>
          <input id="last-name" name="last-name" type="text" autocomplete="family-name"
            class="mt-2 w-full rounded-md bg-white/5 px-3 py-2 text-white placeholder-gray-500 focus:outline-indigo-500" />
        </div>

        <div class="sm:col-span-4">
          <label for="email" class="block text-sm font-medium">E-mail</label>
          <input id="email" name="email" type="email" autocomplete="email"
            class="mt-2 w-full rounded-md bg-white/5 px-3 py-2 text-white placeholder-gray-500 focus:outline-indigo-500" />
        </div>

        <div class="sm:col-span-3">
          <label for="country" class="block text-sm font-medium">País</label>
          <select id="country" name="country"
            class="mt-2 w-full rounded-md bg-white/5 py-2 px-3 text-white outline-none focus:outline-indigo-500">
            <option>Brasil</option>
            <option>Estados Unidos</option>
            <option>Canadá</option>
          </select>
        </div>

        <div class="col-span-full">
          <label for="street-address" class="block text-sm font-medium">Endereço</label>
          <input id="street-address" name="street-address" type="text" autocomplete="street-address"
            class="mt-2 w-full rounded-md bg-white/5 px-3 py-2 text-white placeholder-gray-500 focus:outline-indigo-500" />
        </div>

        <div class="sm:col-span-2">
          <label for="city" class="block text-sm font-medium">Cidade</label>
          <input id="city" name="city" type="text" autocomplete="address-level2"
            class="mt-2 w-full rounded-md bg-white/5 px-3 py-2 text-white placeholder-gray-500 focus:outline-indigo-500" />
        </div>

        <div class="sm:col-span-2">
          <label for="region" class="block text-sm font-medium">Estado</label>
          <input id="region" name="region" type="text" autocomplete="address-level1"
            class="mt-2 w-full rounded-md bg-white/5 px-3 py-2 text-white placeholder-gray-500 focus:outline-indigo-500" />
        </div>

        <div class="sm:col-span-2">
          <label for="postal-code" class="block text-sm font-medium">CEP</label>
          <input id="postal-code" name="postal-code" type="text" autocomplete="postal-code"
            class="mt-2 w-full rounded-md bg-white/5 px-3 py-2 text-white placeholder-gray-500 focus:outline-indigo-500" />
        </div>
      </div>
    </section>

    <!-- Seção de Notificações -->
    <section class="pb-12">
      <h2 class="text-lg font-semibold">Notificações</h2>
      <p class="mt-2 text-sm text-gray-400">Você pode escolher quais notificações deseja receber.</p>

      <div class="mt-8 space-y-8">
        <fieldset>
          <legend class="text-sm font-semibold">Por e-mail</legend>
          <div class="mt-4 space-y-4">
            <label class="flex items-start gap-3">
              <input type="checkbox" name="comments" class="mt-1 h-4 w-4 text-indigo-500 focus:ring-indigo-500">
              <span><strong>Comentários</strong><br><small class="text-gray-400">Avisar quando alguém comentar em um post.</small></span>
            </label>
            <label class="flex items-start gap-3">
              <input type="checkbox" name="candidates" class="mt-1 h-4 w-4 text-indigo-500 focus:ring-indigo-500">
              <span><strong>Candidatos</strong><br><small class="text-gray-400">Avisar quando um candidato se inscrever.</small></span>
            </label>
            <label class="flex items-start gap-3">
              <input type="checkbox" name="offers" class="mt-1 h-4 w-4 text-indigo-500 focus:ring-indigo-500">
              <span><strong>Ofertas</strong><br><small class="text-gray-400">Avisar quando uma oferta for aceita ou rejeitada.</small></span>
            </label>
          </div>
        </fieldset>

        <fieldset>
          <legend class="text-sm font-semibold">Notificações Push</legend>
          <p class="mt-1 text-sm text-gray-400">Enviadas por SMS para o seu celular.</p>

          <div class="mt-4 space-y-3">
            <label class="flex items-center gap-3">
              <input type="radio" name="push" value="all" checked class="text-indigo-500 focus:ring-indigo-500" />
              <span>Todas</span>
            </label>
            <label class="flex items-center gap-3">
              <input type="radio" name="push" value="email" class="text-indigo-500 focus:ring-indigo-500" />
              <span>Mesmo que e-mail</span>
            </label>
            <label class="flex items-center gap-3">
              <input type="radio" name="push" value="none" class="text-indigo-500 focus:ring-indigo-500" />
              <span>Nenhuma</span>
            </label>
          </div>
        </fieldset>
      </div>
    </section>

    <!-- Botões -->
    <div class="flex justify-end gap-4">
      <button type="reset" class="text-sm font-semibold text-gray-400 hover:text-white">Cancelar</button>
      <button type="submit"
        class="bg-indigo-600 hover:bg-indigo-500 text-white px-4 py-2 rounded-md font-semibold text-sm">Salvar</button>
    </div>
  </form>
</body>
</html>
