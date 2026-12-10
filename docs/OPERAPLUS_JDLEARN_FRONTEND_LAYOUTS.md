# Opera+ · JD Learn — specifica dei layout frontend

Questa specifica traduce il prototipo approvato `jdlearn-operaplus-mockup-altre-viste.html` in regole di presentazione per gli override Joomla del template Opera+. Il prototipo contiene segnaposto per discutere la composizione: i suoi nomi, testi, date, numeri e immagini non sono contenuti di produzione.

## Regole vincolanti

- Titoli, descrizioni, biografie, categorie, stati, date, seriali, domande, opzioni, materiali, immagini e collegamenti sono letti dal modello Joomla o da JD Learn.
- Le etichette dell’interfaccia restano stringhe lingua Joomla/JD Learn. Non si aggiunge copy editoriale ai template.
- Una misura o un attributo compare solo se il modello espone il dato. Non si simulano conteggi, badge, esiti, filtri o preferenze.
- Le immagini usano i percorsi validati già esposti dagli override; ACL, routing, paginazione, token e form nativi restano attivi.
- La griglia usa fondo avorio, superfici bianche, testo antracite, accento bordeaux e dettagli oro del prototipo. I pannelli hanno bordi chiari, angoli contenuti e ombre leggere.
- Desktop: griglie a tre colonne per directory/cataloghi e due colonne per schede e dettaglio; tablet: due colonne; mobile: una colonna, con controlli e navigazione senza overflow.

## Viste approvate

| Vista | Composizione visiva | Dati e controlli reali |
| --- | --- | --- |
| Docenti | Testata compatta; schede uniformi in griglia, immagine, nome e biografia breve; paginazione. | Titolo, immagine e biografia JD Learn. Il modello corrente non espone ricerca o conteggio corsi per docente: non si mostrano controlli finti. |
| Profilo docente | Fascia antracite con ritratto circolare e identità; sotto, pannelli Profilo e Corsi affiancati. | Bio/campi pubblici e corsi JD Learn. Si mostra l’immagine disponibile sul profilo; nessun ruolo o specializzazione dedotto. |
| Area didattica | Navigazione personale; quattro indicatori compatti; pannello per riprendere il corso recente. | Conteggi dei corsi non iniziati, in corso, completati e attestati disponibili; corso, progresso e link di ripresa forniti dal riepilogo JD Learn. |
| I miei corsi | Navigazione personale; filtro nativo; corsi raggruppati per stato in schede leggibili, con progresso e azione. | Stati, accesso, percentuale, testo di azione, paginazione e routing già forniti dal componente. Nessuna copertina/categoria inventata. |
| Attestati | Navigazione personale; attestati in due colonne, segno grafico oro, dettagli e download ben allineati. | Titolo, data di rilascio, seriale, stato PDF e URL download reali. Nessuna dicitura “verificato” senza un campo verificabile. |
| Categorie | Elenco in griglia; dettaglio categoria con descrizione, filtri compatti e schede corso. | Nomi e descrizioni categoria, filtri, titoli/sintesi dei corsi e link. Conteggi e copertine assenti dalla vista non si simulano. |
| Percorsi | Schede in due/tre colonne con copertina, categoria, titolo e descrizione; dettaglio con timeline e riepilogo laterale. | Copertine, categorie, titolo, descrizione, sequenza, numero corsi richiesti, progressione e stati disponibili da JD Learn. |
| Quiz | Domande e risposte in colonna ampia; regole, tentativi, timer, stati e feedback in pannello laterale; pannello sotto su mobile. | Form, salvataggio, invio, accessibilità e dati del tentativo restano quelli del quiz. Nessuna domanda/opzione segnaposto. |
| Anteprima lezione | Avviso Joomla; contenuto/player della lezione a sinistra; corso e materiali pubblici a destra. | Si usa il body lezione pubblicato, senza generare un player separato; solo materiali pubblici e link nativi. |
| Preferenze | Titolo e pannello singolo, con stato consenso e relativa azione. | Al momento JD Learn espone il consenso alle email di corso. Le schede Profilo/Notifiche/Accessibilità del prototipo non sono aggiunte senza dati e funzioni reali. |

## Aula didattica

Conservare il programma e il contatore Opera+, la navigazione prima dei materiali e le omissioni deliberate del layout. L’override non deve introdurre azioni alternative, aggirare regole di disponibilità o cambiare i criteri di completamento. Il form invia `lesson.complete` del componente alla rotta Joomla della lezione selezionata, con token, identificativi e chiave di idempotenza nativi. Per un video l’azione manuale compare una sola volta e soltanto quando la lezione la prevede. Verificare assieme il layout e il comportamento quando cambia JD Learn.

## Adozione

Le viste usano override Joomla in `html/com_jlms`; lo stile si carica dopo gli asset JD Learn del template. Gli ID e le classi pubbliche del componente restano invariati salvo wrapper semantici necessari alle griglie. Il CSS è responsive e non modifica il core del componente.

La CI verifica il pacchetto e le regole statiche. Il confronto visivo finale va eseguito nell’ambiente Joomla con contenuti e immagini effettivi: il repository non contiene un database Opera+ né un runtime Joomla.
