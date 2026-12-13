# Opera+ TV

Opera+ TV usa articoli e tag Joomla. La vista dedicata si attiva esclusivamente sulla categoria configurata nello stile del template Opera+.

## Configurazione

1. In **Sistema → Stili template sito**, apri lo stile Opera+ assegnato alla sezione TV.
2. In modalità Standard, imposta **Opera+ TV → Categoria Opera+ TV** e seleziona la categoria dedicata.
3. Seleziona in **Tag disponibili nei filtri** i tag da offrire come filtri pubblici.
4. Crea una voce di menu Joomla di tipo **Articoli → Blog di categoria** per la categoria selezionata.
5. Nel pacchetto delle estensioni installa/aggiorna il plugin Opera+ TV. Negli articoli aggiungi il campo URL YouTube e inserisci nel testo `{operaplus-tv-video}` nel punto in cui deve comparire il player.

La descrizione introduttiva della categoria viene resa da Joomla. Le schede mostrano il titolo, i tag, la copertina recuperata da YouTube e la data di fine pubblicazione quando impostata. Alla scadenza, Joomla toglie l'articolo dalla categoria pubblica. Il dettaglio usa il layout Opera+ TV solo per gli articoli della categoria selezionata.

Gli asset e gli override hanno classi `op-tv` e vengono caricati solo sulle viste della categoria configurata. Le altre categorie e la modalità Magazine continuano a usare i propri layout.
