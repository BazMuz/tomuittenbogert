<form role="search" method="get" action="<?= esc_html(home_url('/')) ?>"
    class="c-form c-form_search flex w-full justify-center mt-6 text-black">
    <label for="searchForm" class="w-full flex">
        <span class="sr-only">
            <?= esc_html(_x('Search for:', 'label', 'sage')) ?>
        </span>
        <input id="searchForm" type="input" name="s" value="<?= esc_html(get_search_query()) ?>" placeholder="Zoek vacature"
            class="rounded-tl-full rounded-bl-full px-4 py-2 w-full" />
        <input type="hidden" name="post_type" value="vacature" />
    </label>
    <button type="submit"
        class="rounded-tr-full rounded-br-full mt-0 font-medium text-[18px] uppercase inline-flex items-center pl-4 pr-6 py-3 no-underline bg-yellow-400 text-black hover:bg-yellow-500">
        Zoek
    </button>
</form>
