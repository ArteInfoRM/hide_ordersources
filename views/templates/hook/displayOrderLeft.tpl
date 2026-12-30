{*
**
*  2009-2025 Arte e Informatica
*
*  For support feel free to contact us on our website at http://www.arteinformatica.eu
*
*  @author    Arte e Informatica <helpdesk@tecnoacquisti.com>
*  @copyright 2009-2025 Arte e Informatica
*  @version   1.0.0
*  @license   MIT
*
*}

<script>
    {literal}
    document.addEventListener('DOMContentLoaded', function() {
        var button = document.getElementById('toggle-order-sources');
        var orderSourcesList = document.getElementById('order-sources-list');

        // Initially hide the order sources list
        orderSourcesList.style.display = 'none';
        button.textContent = '{/literal}{l s='Show Order Sources'  mod='hide_ordersources'}{literal}';

        button.addEventListener('click', function() {
            if (orderSourcesList.style.display === 'none' || orderSourcesList.style.display === '') {
                orderSourcesList.style.display = 'block';
                button.textContent = '{/literal}{l s='Hide Order Sources'  mod='hide_ordersources'}{literal}';
            } else {
                orderSourcesList.style.display = 'none';
                button.textContent = '{/literal}{l s='Show Order Sources'  mod='hide_ordersources'}{literal}';
            }
        });
    });
    {/literal}
</script>
<div class="card-body d-print-none">
<button id="toggle-order-sources" class="btn btn-primary">{l s='Show Order Sources'  mod='hide_ordersources'}</button>
</div>