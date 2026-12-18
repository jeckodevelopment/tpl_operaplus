# Changelog

## [2.4.15] — 2026-12-19 (Opera+ TV pagination arrows)

- Ripristinati i quattro simboli di navigazione della paginazione Opera+ TV (« ‹ › ») senza dipendenza dai font icone Joomla (PR #211).
- Modifica circoscritta al layout categoria Opera+ TV.


## [2.4.14] — 2026-12-18 (Opera+ TV pagination)

- Corretti contrasto, dimensioni e allineamento dei pulsanti di paginazione esclusivamente nella categoria Opera+ TV (PR #207).
- Nessuna modifica ai layout delle altre sezioni o al comportamento Joomla.


## [2.4.13] — 2026-12-14 (Opera+ TV category title alignment)

- Il titolo della categoria Opera+ TV parte alla stessa quota superiore dei moduli sidebar-right nei dettagli TV. Rimossi solo il margine del messaggio Joomla vuoto e il padding superiore della vista categoria.

## [2.4.12] — 2026-12-14 (Opera+ TV title and sidebar alignment)

- Nei dettagli TV su desktop, il titolo si allinea al bordo superiore dei moduli sidebar-right rimuovendo solo il margine del contenitore Joomla vuoto e il padding superiore dell'articolo. La categoria e gli altri breakpoint restano invariati rispetto alla 2.4.11.

## [2.4.11] — 2026-12-14 (Opera+ TV title spacing)

- Ridotto a 16 px lo spazio superiore tra fascia di navigazione e titolo, solo nelle viste categoria e articolo Opera+ TV.

## [2.4.10] — 2026-12-14 (Opera+ TV category description width)

- La descrizione della categoria Opera+ TV usa tutta la larghezza disponibile, senza i limiti tipografici generali applicati ai paragrafi delle altre sezioni.

## [2.4.9] — 2026-12-14 (Opera+ TV gallery width)

- La vista categoria Opera+ TV riconosce il proprio contenitore e nasconde solo la sidebar destra, usando tutta la larghezza del corpo pagina.
- Aumentata ancora di poco la dimensione del titolo delle card nella griglia a tre colonne; la regola si applica solo alle card Opera+ TV.

## [2.4.8] — 2026-12-14 (Opera+ TV category layout)

- Aumentata leggermente la dimensione dei titoli delle card nella griglia a tre colonne.
- Nascosta la sidebar destra soltanto nella categoria con layout Opera+ TV, mantenendola negli articoli video e nelle altre viste.

## [2.4.7] — 2026-12-14 (Opera+ TV card typography)

- La dimensione dei titoli delle card Opera+ TV segue il numero di colonne configurato nella voce di menu; tipografia e impaginazione delle altre sezioni restano invariate.

## [2.4.6] — 2026-12-14 (Opera+ TV menu layout)

- La griglia Opera+ TV rispetta le colonne e il numero di articoli per pagina configurati nella voce di menu; tutti gli articoli della pagina restano presentati come card.

## [2.4.5] — 2026-12-14 (Opera+ TV article player)

- Corretto il contesto dell’articolo nel layout dedicato Opera+ TV: usa l’articolo fornito dalla vista Joomla, ripristinando titolo, contenuto e player senza modificare gli altri layout.

## [2.4.4] — 2026-12-13 (Opera+ TV category fix)

- Corretto il recupero degli ID tag nella vista Opera+ TV: evita l’errore PHP che interrompeva la pagina categoria e mantiene filtri e tag delle card.

## [2.4.3] — 2026-12-13 (Opera+ TV)

- Aggiunta videoteca Opera+ TV configurabile per categoria.

## [2.4.2] — 2026-12-11 (candidato, non pubblicato)

- Hardening di sicurezza: protezione del feedback quiz, URL e metadati privati, layout nativi Joomla, diagnostica e gestione CSS attraverso il Web Asset Manager.
- CI: Actions vincolate a commit, verifica SHA-256, pacchetti riproducibili, gate lifecycle e verifica del trasferimento del pacchetto.
- Collaudo staging e approvazione del rilascio ancora necessari; feed stabile invariato.

## [2.4.1]

- JD Learn: testo bianco leggibile sul pulsante «Lezione successiva» dopo il completamento del video, in tema chiaro e scuro.
- JD Learn: il completamento manuale ritorna alla lezione selezionata senza passare dalla scheda del corso. Rimossi il duplicato del form video e il pulsante manuale sui video a completamento automatico. Presentazione dell’aula Opera+ invariata da questo intervento.

- JD Learn: introduzione del catalogo a larghezza piena; etichetta docente non cliccabile, collegamenti mantenuti su fotografia e nome.
- JD Learn: il catalogo rispetta la visibilità di categorie e percorsi configurata nella voce di menu e mostra l'introduzione formattata; conservato il contesto dei filtri.
- JD Learn: corretta la larghezza del box temporizzazione quiz; conto alla rovescia grande e separato dalla scadenza localizzata, date leggibili anche su mobile.
- JD Learn: aula con programma sempre visibile, navigazione lezioni prima dei materiali con pulsanti più evidenti (successiva primaria, precedente secondaria), rimozione dei docenti ripetuti e intestazione del corso più leggibile.
- JD Learn: titolo Descrizione nella scheda corso e rimozione dei messaggi generici sul livello di accesso; azioni e avvisi operativi invariati.
- JD Learn: rimossa l'indicazione di iscrizione automatica dalle card del catalogo, mantenendo gli stati di approvazione, avanzamento e accesso.
- JD Learn: etichetta docente visibile in maiuscolo nelle card del catalogo, sopra il nome e accanto alla foto, in coerenza con il dettaglio corso.

## [2.4.0] — 2026-12-05

- Magazine: immagini inline nei box editoriali con larghezza massima pari allo spazio interno, proporzioni preservate, nessun ingrandimento forzato e didascalie responsive (PR #157).
- In abbinamento a Opera+ Extensions 2.4.0; grafica, griglia e box esistenti invariati. Collaudo positivo dichiarato dal referente il 5 dicembre 2026.

## [2.3.0] — 2026-12-05

- Magazine: griglia 9+3 nella vista articolo con sidebar, homepage e altre viste 8+4, larghezza piena senza sidebar e impilamento fino a 900 px (PR #154).
- JD Learn: consolidamento degli override pubblici di catalogo, dettaglio corso, aula e syllabus, docenti, quiz, attestati e Area Didattica; presentazione coerente del docente e dei progressi, rifiniture responsive e di leggibilità.
- Rilascio stabile cumulativo del ciclo 2.3.0-rc, con cronologia dettagliata delle candidate conservata sotto. La versione del template non implica il rilascio stabile di JD Learn.

## [2.3.0-rc.44] — fallback chip docente nel corso recente

- Se la versione frequentata non include uno snapshot docente, la dashboard riprende la proiezione della versione pubblicata del corso, come il catalogo.
- Mantiene la proiezione pubblica e i controlli di visibilità di TeacherProfiles.
- Aggiornata la versione del template e degli asset.

## [2.3.0-rc.43] — chip docente nel corso da riprendere

- La dashboard usa la stessa proiezione pubblica dei docenti del catalogo, basata sulla presentazione della versione del corso iscritta dall’utente.
- Il ritratto del contatto Joomla e l’immagine docente seguono gli stessi controlli di visibilità e fallback già usati dal catalogo.
- Aggiornata la versione del template e degli asset.

## [2.3.0-rc.42] — dashboard Area Didattica secondo mockup

- La dashboard usa l’intestazione della voce di menu, mantiene i tre riepiloghi essenziali, mostra gli attestati come collegamento con conteggio e offre un accesso diretto a “I miei corsi”.
- La card del corso recente mette in evidenza il titolo, applica il trattamento docente già usato nel catalogo e allinea il pulsante “Riprendi” alla barra di avanzamento.
- Aggiornata la versione del template e degli asset.

## [2.3.0-rc.41] — intestazione dashboard da voce menu

- Il titolo della dashboard usa l’intestazione configurata nella voce di menu; in sua assenza usa il titolo della voce e poi la stringa localizzata di JD Learn.
- Aggiornata la versione del template e degli asset.

## [2.3.0-rc.40] — dashboard Area Didattica

- Rimosso il testo introduttivo fisso dalla dashboard; il titolo resta quello localizzato di JD Learn.
- Aggiornata la versione del template e degli asset.

## [2.3.0-rc.39] — contrasto del ritorno dal quiz

- Rende leggibile il link “Torna alla lezione” dopo un tentativo concluso, imponendo un colore scuro su sfondo chiaro anche negli stati visitato, hover e focus.
- Incrementa la versione del template e degli asset per invalidare la cache della build precedente.

## [2.3.0-rc.37] — aggiornamento directory docenti

- Corregge la directory docenti: titoli e freccia restano leggibili anche senza ritratto.
- Aggiorna la versione del template e degli asset per rendere effettivo l’aggiornamento del pacchetto e invalidare la cache CSS.

## [2.3.0-rc.36] — biografia docente e directory docenti

- Mostra la biografia completa nella scheda Profilo, mantenendo un riepilogo breve nell’intestazione e i campi profilo disponibili.
- Sistema la directory Tutti i docenti: ritratti contenuti, schede uniformi, griglia responsive e accesso al profilo visibile.
- Mantiene testi e contenuti alimentati da JD Learn e dai file lingua Joomla.

## [2.3.0-rc.35] — pagina docente e feedback dei quiz

- Ridisegnato il profilo docente secondo il mockup: ritratto, identità, azioni localizzate e scheda corsi; i campi profilo vuoti non generano più pannelli vuoti.
- Le schede dei corsi del docente mostrano categoria, numero di lezioni e collegamento al corso usando i dati pubblici disponibili.
- Resi espliciti gli stati verde e rosso delle risposte selezionate nei tentativi conclusi con feedback disponibile, con regole CSS prioritarie rispetto agli stili Joomla/Bootstrap.

## [2.3.0-rc.34] — evidenziazione delle risposte al Quiz

- Dopo la consegna, le opzioni selezionate corrette e non corrette riprendono gli avvisi verde e rosso del template, quando il feedback è disponibile.

## [2.3.0-rc.33] — docente sotto il titolo della lezione

- Spostata la chip con ritratto e nome del docente sotto il titolo della lezione nell’aula, con lo stesso collegamento al profilo.

## [2.3.0-rc.32] — docente in aula e gerarchia Quiz

- Il docente compare sotto il titolo del corso e la posizione lezione, in una chip con ritratto del contatto Joomla e fallback al profilo JD Learn.
- La pagina Quiz distingue il timer e le regole, le domande e lo storico dei tentativi.
- Lo storico è separato dalle azioni del quiz; le nuove etichette sono localizzate nei file lingua del template.

## [2.3.0-rc.31] — rifinitura dell’aula

- Ridotto il margine superiore dell’aula e rimosso il link “I miei corsi” dall’intestazione.
- Aumentata leggermente la dimensione del titolo del corso e dello stato di completamento.
- Stilizzati i controlli di velocità e sottotitoli del player e alleggerita la sezione descrizione/materiali.
- Il pulsante di completamento manuale della lezione video segue la descrizione, come nella gerarchia del mockup.

## [2.3.0-rc.30] — intestazione e avanzamento dell’aula

- Riuniti titolo del corso, posizione della lezione e avanzamento nella riga compatta del mockup.
- Il progresso usa etichette Joomla localizzate, barra proporzionata e percentuale.
- Conservati link a docente e area didattica e messaggio di completamento.

## [2.3.0-rc.29] — ordine dei contenuti nell’aula

- Nella lezione video, il player precede titolo e stato della lezione, seguendo la gerarchia del mockup approvato.
- Ridimensionate le intestazioni dell’aula e rifinite spaziatura e testo di stato.
- Conservati i controlli, gli identificatori e le stringhe gestite dal componente e dai file lingua.

## [2.3.0-rc.28] — etichette del programma in aula

- Il titolo della scheda syllabus usa la formulazione approvata “Programma del corso”, gestita nei file lingua del template.
- Il numero di lezioni nei moduli usa etichette singolari e plurali localizzate.

## [2.3.0-rc.27] — correzione etichetta conteggio lezioni in aula

- Il conteggio delle lezioni nei moduli dell’aula usa la stringa localizzata del template, disponibile nel frontend in italiano e inglese.

## [2.3.0-rc.26] — rifinitura del syllabus in aula

- Il riepilogo delle lezioni completate usa stringhe localizzate in italiano e inglese.
- Gli indicatori di completamento e lezione corrente restano visibili quando JD Learn aggiorna lo stato senza ricaricare la pagina.
- La lezione corrente completata mostra distintamente la selezione e il completamento.

## [2.3.0-rc.25] — programma del corso nell’aula JD Learn

- L’aula presenta il programma in una scheda dedicata con moduli espandibili, conteggio localizzato delle lezioni e stati visivi per le lezioni completate e in corso.
- Il programma resta in alto e segue lo scorrimento su desktop; sui dispositivi stretti mantiene il controllo di apertura e chiusura previsto da JD Learn.
- La lezione e i materiali mantengono i dati e i collegamenti originali di JD Learn.

## [2.3.0-rc.24] — pulsanti arrotondati e ritorno al catalogo

- Il collegamento “Tutti i corsi” nel dettaglio del corso usa lo stesso stile a pulsante degli altri ritorni al catalogo.
- Uniformato a 5 px il raggio degli angoli dei pulsanti del template standard, del magazine e delle viste JD Learn.

# Changelog — Opera+ per Joomla 6

## [2.3.0-rc.23] — hotfix query dettaglio corso

- Corretto il binding dei parametri delle query nel template: Joomla riceve variabili locali modificabili per riferimento.
- Ripristina il rendering del dettaglio corso con date di pubblicazione e durata delle lezioni.


## [2.3.0-rc.22] — rifiniture schede e dettaglio corsi JD Learn

- Le card del catalogo allineano stato e azione in fondo anche quando mancano descrizione o docente.
- Il box informazioni mostra disponibilità dal/al con date di pubblicazione; la data finale è omessa se non valorizzata. Rimosso il pannello calendario.
- Il completamento del corso è raccolto in un accordion chiuso, nella colonna del programma.
- Il programma mostra la durata registrata per ogni lezione quando disponibile e marca solo le lezioni opzionali.


## [2.3.0-rc.21] — recupero del ritratto contatto nel dettaglio corso

- La vista corso recupera l’immagine pubblica del contatto Joomla associato al docente, applicando stato pubblicato, livelli di accesso e lingua anche alla categoria del contatto.
- Se il contatto non ha un’immagine pubblica valida, resta il ripiego sul ritratto JD Learn.


## [2.3.0-rc.20] — ritratto docente dal contatto Joomla

- Il dettaglio corso usa direttamente l’immagine del contatto Joomla già filtrata e validata dal modello pubblico di JD Learn.
- L’immagine del profilo docente JD Learn resta il fallback quando il contatto non ha un ritratto.


## [2.3.0-rc.19] — correzione riepilogo corso

- Le informazioni del corso sono organizzate in righe complete, con separatori continui e spaziatura uniforme.
- L’etichetta del conteggio lezioni usa le stringhe localizzate del template.
- Il ritratto docente prova in sequenza l’immagine del contatto Joomla e quella del profilo JD Learn, conservando solo immagini locali valide.


## [2.3.0-rc.18] — dettaglio corso JD Learn allineato al mockup

- Programma didattico in righe numerate, con moduli, requisiti e anteprime preservati; descrizione e programma precedono gli altri dettagli del corso.
- Scheda “Informazioni sul corso” resa compatta e affiancata al contenuto, con conteggio localizzato delle lezioni e profili docenti collegati, inclusa la foto locale Joomla quando disponibile.
- Nessun testo editoriale aggiunto alle viste.


## [2.3.0-rc.17] — spaziatura naturale delle schede catalogo

- Rimuove l’altezza minima artificiale delle schede e i margini automatici che creavano vuoti tra descrizione, docente e stato.
- Mantiene separatori e spaziature compatte seguendo il flusso effettivo dei contenuti.


## [2.3.0-rc.16] — catalogo corsi allineato al mockup

- Riduce l’altezza delle copertine e riorganizza la scheda con metadati, titolo, descrizione, docente e azione in una gerarchia coerente col mockup.
- Compatta lo stato di iscrizione nel piè di scheda e mantiene le azioni reali di ripresa, revisione e accesso al corso.
- Ricostruisce la barra filtri con icona, contesto, stato mostra/nascondi e conteggio localizzati tramite le stringhe Joomla.


## [2.3.0-rc.15] — fedeltà geometrica delle viste JD Learn

- Corregge la scheda attestato con impaginazione informativa a sinistra e indicatore/download a destra, evitando la rottura verticale del pulsante.
- Allinea le schede docente, categorie, corsi per categoria e i pannelli della dashboard alle proporzioni e alla gerarchia del mockup.
- Riutilizza copertine, conteggi, durata, docenti, stato di accesso e azioni già disponibili in JD Learn; non introduce testi editoriali o dati dimostrativi.


## [2.3.0-rc.14] — formalizzazione dei layout frontend JD Learn

- Formalizza in documentazione i dieci layout frontend approvati, con regole d’uso dei contenuti Joomla/JD Learn e vincoli responsive.
- Allinea docente, area didattica, percorsi, quiz e anteprima lezione alla struttura del prototipo approvato.
- Usa soltanto campi reali per riepiloghi, attestati, percorsi e preferenze; rimuove ogni necessità di contenuti segnaposto nelle viste.

## [2.3.0-rc.13] — rifiniture del quiz, della categoria e del syllabus

- Corregge il contrasto del link che apre il quiz nell’aula.
- Mostra la categoria del corso come etichetta sopra il titolo, coerente con la gerarchia del mockup.
- Indica le lezioni completate con una spunta accessibile, come nel mockup.


## [2.3.0-rc.12] — testata catalogo JD Learn

- Allinea la gerarchia della testata del catalogo al mockup: titolo e conteggio in evidenza, navigazione secondaria e spaziatura editoriale.
- Usa il titolo e l’intestazione della voce di menu attiva quando configurati in Joomla; non aggiunge testi descrittivi hardcoded.
- Mantiene ordinamento e filtri compatti subito sotto la testata.


## [2.3.0-rc.11] — schede catalogo JD Learn allineate al mockup

- Sposta la categoria in un’etichetta sulla copertina.
- Mostra conteggio localizzato delle lezioni e durata compatta prima del titolo, usando i dati della versione pubblicata in JD Learn.

## [2.3.0-rc.10] — robustezza catalogo JD Learn

- Evita il blocco di com_jlms se il registro Web Asset non contiene gli stili e-learning del template.
- Protegge il catalogo da paginazione non disponibile e valida le immagini docente come nel componente JD Learn.

## [2.3.0-rc.9] — foto contatto Joomla per i docenti

- Preferisce nelle viste JD Learn la foto del contatto Joomla pubblico associato al docente.
- Usa la foto del profilo JD Learn quando non è disponibile un’immagine del contatto.

## [2.3.0-rc.8] — avatar dei docenti nelle viste JD Learn

- Aggiunge le foto del profilo docente accanto ai nomi nelle schede del catalogo.
- Compatta la sezione docente nella pagina del corso, senza ripetere la biografia già disponibile nel profilo.

## [2.3.0-rc.7] — catalogo e materiali dell’aula

- Porta ordinamento e conteggio dei risultati nella barra sopra i filtri; resta un accordion compatto e usa esclusivamente le stringhe e i dati di Joomla/JD Learn.
- Rende più coerenti proporzioni delle copertine, spaziatura e gerarchia delle schede corso con il mockup.
- Mostra prima i materiali della lezione e poi quelli del corso nell’aula.


## [2.3.0-rc.6] — ordine delle colonne nell’aula

- Assegna esplicitamente le aree della griglia dell’aula con direzione sinistra-destra: contenuto della lezione a sinistra e syllabus a destra; su mobile il syllabus precede il contenuto.


## [2.3.0-rc.5] — allineamento strutturale delle viste JD Learn

- La pagina del corso presenta programma e materiali accanto al testo e mantiene i dati del docente nella colonna informativa.
- Il profilo docente, l’aula, il riepilogo corsi e gli attestati ricevono una gerarchia e una spaziatura coerenti con il mockup, usando soltanto dati e stringhe native.
- Le pagine JD Learn usano tutta la larghezza del layout principale; eventuali moduli laterali vengono disposti sotto il contenuto.
- Il programma dell’aula resta nella colonna laterale durante lo scorrimento e sopra la lezione sui dispositivi stretti.


Cronologia delle modifiche al template, dalla versione più recente alla meno recente.

Le date sono riportate solo quando documentate con certezza. Per installazione e utilizzo consulta il [README](README.md) e la [guida agli stili](GUIDA_STILI.md).

## [2.3.0-rc.4] — viste docente, aula, quiz e attestati

- Profilo docente riorganizzato in una testata con immagine, biografia, campi del profilo e corsi associati; i dati e le etichette restano gestiti da Joomla.
- Aula disposta su due colonne con programma in alto e sticky su desktop; l’impaginazione torna a una colonna su schermi stretti e riduce la dimensione dei titoli.
- Pulsanti del quiz resi leggibili con contrasto esplicito sul colore di sfondo.
- Pagina attestati organizzata in schede e conteggio localizzato; dati e azioni continuano a provenire da JD Learn.

## [2.3.0-rc.3] — correzioni catalogo, scheda e aula

- Rimosso il copy editoriale aggiunto al catalogo: titolo e link usano le stringhe native di JD Learn/Joomla; riepiloghi e descrizioni provengono esclusivamente dai contenuti configurati in Joomla.
- Copertina della scheda corso resa interamente visibile senza ritaglio e separata dal testo descrittivo.
- Griglie della scheda corso e dell’aula rese esplicite con priorità rispetto agli stili legacy; il syllabus resta nella colonna laterale su desktop e si dispone sopra la lezione su mobile.

## [2.3.0-rc.2] — correzioni JD Learn

- Corretto il catalogo: intestazione editoriale, numero dei corsi, card compatte e filtri in accordion chiuso per default con griglia ordinata all’apertura.
- Ricostruito l’hero della scheda corso con titolo e presentazione affiancati alla copertina; layout contenuti/informazioni e aula con griglie esplicite e float legacy neutralizzati.
- Aggiunto il fallback del template per `completion_rule` assente nel DTO delle versioni di JD Learn presenti su staging.

## [2.3.0-rc.1] — release candidate

- Area corsi Opera+: stile coerente con il tema Standard per catalogo, scheda, aula e viste correlate.
- Override Joomla per tutte le viste frontend pubbliche JD Learn, con hook Opera+ per la personalizzazione e markup del componente preservato. Inclusi i frammenti dashboard richiamati dai layout tramite `require`.
- Nei cataloghi corsi e categoria i filtri sono racchiusi in `details/summary` nativi, compatti per impostazione iniziale e aperti quando sono attivi. Nessun JavaScript per la disclosure.
- Asset CSS caricati soltanto sulle pagine `com_jlms`; filtri, paginazione, permessi e logica di apprendimento restano nativi.

## [2.2.5] — 2026-11-29 (collaudo approvato)

- Privacy: Manrope variabile WOFF2 ospitato localmente, licenza SIL OFL 1.1 inclusa. Rimosse tutte le richieste Google Fonts del template. Modalità Automatico e Solo sistema invariate; la scelta Manrope già salvata ora carica il font locale senza migrazione.

## [2.2.4] — 2026-11-29 (collaudo approvato)

- Homepage Standard: separatore bordeaux di 4 px sopra la fascia editoriale, per distinguere chiaramente la sezione dalla precedente senza aumentare la spaziatura. Documentata la verifica del chrome modulo Joomla per la visibilità del titolo.

## [2.2.3] — versione intermedia, inclusa nella 2.2.4

- Homepage: chrome Joomla `html5` nella posizione featured, così il titolo configurato del modulo viene mostrato quando abilitato; fascia editoriale rosa cipria e titolo serif bordeaux con filetto dorato. Nessuna modifica ai dati o ai layout Magazine.

## [2.2.2] — 2026-11-28 (13/13 controlli manuali superati; rifinitura fascia nella 2.2.3)

- Homepage Standard: layout Articoli `homepage-grid` con card editoriali del Magazine e griglia responsive, mantenendo selezione e ACL Joomla.
- Footer comune: campi associativi e claim facoltativi, senza valori predefiniti ripristinati; righe vuote omesse. Tipografia più compatta su entrambi gli stili.

## [2.2.1] — 2026-11-28 (collaudo approvato)

- Homepage Standard: fasce compatte, alternanza avorio/antracite con pannelli bordeaux, contrasto di soprattitoli, numeri e pulsanti outline, icone decorative per scuole e territorio. CSS separato, caricato solo sulla Home; Magazine e pagine interne invariati.

## [2.2.0] — 2026-11-28

- Magazine: box editoriali semantici (Opera+ Editorial Box 1.0.0), sfondo CTA chiara condiviso, tipografia compatta, allineamento destro con flusso del testo e layout a tutta larghezza nei contenitori stretti. Richiede il corrispondente aggiornamento delle estensioni. Collaudo in corso.

## [2.1.2] — 2026-11-28

- Magazine: fallback configurabile dall’immagine introduttiva nell’articolo completo, attivo per default. Conserva alt e didascalia, precedenza della copertina dedicata e rendering nativo, senza modificare i dati o il core Joomla.

## [2.1.1] — 2026-11-28

- Magazine: il titolo del singolo articolo è l'H1 anche quando la voce di menu della categoria imposta un'intestazione. Le intestazioni dei menu direttamente associati agli articoli restano contesto visivo; categorie, archivio e stile Standard invariati.

## [2.1.0] — 2026-11-28

- Rilascio stabile delle modifiche 2.1.0-rc.1–3: doppia navigazione Magazine, menu Ecosistema allineato in alto a destra nella fascia del logo, hamburger unico mobile, separazione dei moduli Standard. Nessuna modifica funzionale rispetto alla RC3, approvata dall'utente. Pubblicazione dopo CI; aggiornamento Joomla dopo verifica dell'asset pubblico.

## [2.1.0-rc.3] — 2026-11-28

- Magazine: menu Ecosistema allineato in alto a destra nella riga del logo, con colore accentato bordeaux (chiaro) / oro rosato (scuro), peso più leggibile, separatori sottili e nessuna colonna vuota se mancano le azioni header. Logo, menu editoriale e hamburger invariati.

## [2.1.0-rc.2] — 2026-11-28

- Standard: sfondo trasparente del contenitore sidebar, senza alterare i pannelli dei singoli moduli; gli spazi mostrano lo sfondo pagina. Magazine: menu Ecosistema discreto, allineato al logo sulla destra, senza sottolineatura permanente, con menu editoriale distinto e target mobile da 44 px.

## [2.1.0-rc.1] — 2026-11-27

- Navigazione Ecosistema opzionale per Magazine, con posizione Joomla `magazine-topnav`, un solo hamburger mobile e logo verso la homepage editoriale configurata. Standard e feed stabile invariati. Collaudo manuale aggiuntivo richiesto.

## [2.0.0] — 2026-11-27

- Rilascio stabile del template con stili nativi Standard e Magazine, layout editoriali, integrazioni Atlas e CTA, accessibilità, SEO e ottimizzazioni responsive. 95/95 casi di collaudo accettati; 15/15 riferimenti grafici approvati. Lighthouse dichiarato 98/100, LCP 2,1 s, CLS 0 (misure di laboratorio). Nessuna modifica funzionale rispetto alla RC13. Installare con backup e verificare su staging.

## [2.0.0-rc.13] — 2026-11-27 (stabilità del rendering)

- Evita la visualizzazione transitoria del menu mobile esteso nei browser con supporto alla media query scripting; preserva la navigazione senza JS. Nessuna variazione grafica intenzionale dopo l'inizializzazione. Issue #67: misurazione Lighthouse e attribuzione CLS/LCP sullo staging ancora necessarie.

## [2.0.0-rc.12] — 2026-11-26 (ricollaudo grafico 7B)

- Breadcrumb dopo titolo e sottotitolo, quando presenti. Byline Magazine esplicita con autore, data senza prefissi e tempo di lettura, separatori e filetto; rispetto delle opzioni Joomla e fallback nativo Standard. Archivio, longform e scheda spettacolo invariati.

## [2.0.0-rc.11] — 2026-11-26 (collaudo grafico 7B)

- Breadcrumb nativo nella fascia sfumata anche senza intestazione; metadati e tempo di lettura in byline editoriale; scheda spettacolo a fine testo; archivio con immagini, lista e filtri coerenti. Longform e Standard invariati. Ricollaudo mirato richiesto, issue #60.

## [2.0.0-rc.10] — 2026-11-26 (estensione fascia editoriale)

- Pagine editoriali interne: intestazione nativa Joomla come fascia sfumata. Titolo nativo, immagine generale o personalizzata, sottotitolo e altezza via plugin facoltativo Extensions 1.0.2. Homepage, Standard, corsi e Itemid ereditati invariati.

## [2.0.0-rc.9] — 2026-11-26 (collaudo 5B)

- Recensione Magazine: scheda spettacolo dopo l'immagine completa, prima del testo. In assenza di immagine resta all'inizio del corpo. Eventi Joomla, testo originale, tempo di lettura e controlli ACL preservati. BUG-016: conferma grafica mirata richiesta.

## [2.0.0-rc.8] — 2026-11-26 (collaudo 5A)

- Magazine: contrasto Leggi tutto nativo, marcatori editoriali D/R e gerarchia dell'intervista anche nell'editor, campi automatici Joomla della recensione con etichette e valori leggibili; nelle categorie, Teatro e altri campi diventano metadati compatti senza punti elenco. Nessun cambiamento alla navigazione longform, ai campi strutturati o allo stile Standard. BUG-013–015: ricollaudo manuale richiesto.

## [2.0.0-rc.7] — 2026-11-26 (collaudo 4C)

- Scheda autore Magazine: opzione articoli esplicita della voce di menu, recupero tramite modello Contenuti con parametri globali isolati e collegamenti nativi costruiti dall'identità dell'articolo. Conservati filtri autore, ACL, stato, lingua e pubblicazione; profilo grafico invariato. BUG-012 in ricollaudo manuale.

## [2.0.0-rc.6] — 2026-11-26 (ricollaudo 4A)

- Navigazione precedente/successivo del singolo articolo Magazine: testo bianco su bordeaux, frecce indipendenti dal font delle icone, focus visibile e disposizione responsive; paginazione categorie invariata. Test browser chiaro/scuro, link lunghi, tastiera e viewport mobile. Ricollaudo manuale CAT-04 necessario.

## [2.0.0-rc.5] — 2026-11-26 (collaudo 4A)

- Griglia, elenco e dossier Magazine rispettano la scelta del testo introduttivo; metadati editoriali compatti con opzioni e link nativi preservati.
- Paginazione Magazine: numero corrente bianco su bordeaux, controlli separati e icone indipendenti dal font, anche in tema scuro. Standard e corsi conservano il fallback.
- BUG-009–011: ricollaudo manuale CAT-01–04 necessario; nessuna pubblicazione stabile.

## [2.0.0-rc.4] — 2026-11-25 (collaudo 1C)

- Tradotte integralmente le etichette, le opzioni, le descrizioni e la documentazione integrata dell'editor stili in italiano e inglese; corretti i testi italiani residui nel catalogo inglese (BUG-007). Valori dei parametri e layout invariati. Controlli statici e caricamento nativo dei cataloghi in CI.

## [2.0.0-rc.3] — 2026-11-25 (collaudo 1A)

- Data di release coerente e verificata dalla CI; descrizione tradotta anche nella modifica degli stili, anteprima e miniatura backend dai riferimenti editoriali versionati.
- Rimosso il selettore di modalità e i tab editoriali globali; opzioni Magazine in Aspetto solo per lo stile Magazine. Il filtro del campo tecnico conserva il tipo già registrato, senza dipendere dal titolo.
- Registrati i rilievi manuali RC1/RC2; ricollaudo RC3 necessario, nessun rilascio stabile o deploy.

## [2.0.0-rc.2] — Audit trasversale

- Canonical senza parametri sensibili e token Joomla; route e paginazione conservate. Descrizioni con separazione dei blocchi, media URL più robusti, date legacy non valorizzate.
- Eliminato helper inutilizzato; riuso URL base, menu e parametri dei moduli. Allineato fallback H1 al manifest.
- Ridotte ricerche DOM dei sottomenu e letture dei mega menu; reset responsivo dello stato mobile, aggiornamento caroselli accorpato per frame. Test SEO e browser aggiuntivi.
- Nessuna modifica alle tavole approvate o al canale stabile.

## [2.0.0-rc.1] — Candidata al rilascio (staging)

- ZIP riproducibile, SHA-256 e verifica contenuto; nessuno script di sviluppo nella nuova installazione.
- Migrazione 1.29.0: rimozione dei soli script di test precedentemente installati, conservazione di file personalizzati e stili.
- Canale aggiornamento stabile distinto e inizialmente vuoto; prerelease GitHub con due suite CI obbligatorie, senza pubblicazione stabile o deploy.

## [1.29.0] — Retrocompatibilità, accessibilità e sicurezza

- Escape contestuale, ripristino del focus, menu mobile utilizzabile senza JavaScript, controlli tradotti IT/EN e skip link visibile anche con header sticky.
- Ridotto il lavoro del posizionatore mega menu: nessun listener se non ci sono pannelli; resize/scroll accorpati per frame.
- Validazione uniforme degli URL immagini, fallback nativo del catalogo corsi per utenti non autorizzati, ACL esplicita dei campi recensione e nomi accessibili dei link Leggi tutto.
- Test automatici browser e Joomla reale; registro di regressione e collaudo manuale aggiornati.

## [1.28.0] — Configurazione editoriale e consolidamento

- Proporzioni 16:10, 16:9 o 1:1 per le immagini editoriali, overlay classico o più marcato e separatori configurabili; default invariati.
- Corretto il fallback dei corsi non accessibili al layout nativo Joomla, validazione URL copertina e finestre di pubblicazione dei metadati articolo.
- Evitato il doppio calcolo SEO degli articoli Magazine; riconoscimento homepage basato sulla route reale anche in Standard.
- Budget degli asset più stringenti, test configurazione e guide amministratore/redattore.

## [1.27.0] — SEO, mobile e prestazioni

- Open Graph e Twitter Card tramite API documento Joomla; precedenza immagine articolo, poi menu e fallback, rispetto dei metadati esistenti.
- Eliminata la query SQL dell'immagine articolo; URL validati e canonical esistente conservato oppure fallback con soli parametri di tracking rimossi.
- Font di sistema predefiniti nel Magazine, opzione Manrope e Standard invariato in modalità automatica. Nessuna nuova libreria.
- Reflow a 320 px, controlli touch, menu mobile scorrevole, contenuti multimediali e tabelle contenuti localmente; test e budget asset.

## [1.26.0] — Integrazioni editoriali Magazine

- CSS di contenuto TinyMCE con classi selezionabili per sommario, domanda e risposta; disponibile anche nella variante `.min.css` richiesta da Joomla.
- Riuso delle Extensions 1.0.0 per newsletter, CTA, associazioni Atlas e sei modelli HTML: nessun modulo o plugin duplicato.
- Collaudo nativo con il pacchetto Extensions fissato al commit stabile: wrapper e sidebar vuoti, fallback manuale, tre CTA e file CSS dell'editor.
- Riconciliazione matrice e registro collaudi, senza dichiarare concluso il collaudo visuale manuale.

## [1.25.0] — Carosello e mosaico Magazine

- Due layout alternativi nativi `magazine-carousel` e `magazine-mosaic`, con selezione e filtri Joomla invariati.
- Carosello a scorrimento manuale, pulsanti accessibili, nessun autoplay e fallback utilizzabile senza JavaScript; mosaico con prima scheda a tutta larghezza.
- Test di rendering, fallback e browser su desktop, tablet e mobile, chiaro e scuro.

## [1.24.0] — Archivio, autore e recensioni

- Layout Magazine per archivio nativo Joomla (articoli archiviati), ricerca, filtri mensili/annuali e paginazione.
- Layout autore basato sui contatti Joomla collegati a utenti: biografia pubblica, ritratto, ruolo e articoli recenti filtrati dal modello nativo. Nessuna esposizione dei dati privati del profilo.
- Scheda spettacolo con dodici campi personalizzati facoltativi, data della recita distinta dalla pubblicazione e rispetto dei livelli di accesso.
- Il piano di collaudo Markdown nel repository diventa il registro ufficiale.

## [1.23.0] — Pagine editoriali Magazine

- Layout alternativi nativi per categorie griglia, elenco e dossier; articolo, approfondimento, intervista e recensione. Riuso del rendering Joomla, metadati, plugin, paginazione e ACL.
- Tempo di lettura Unicode configurabile (200 parole/minuto), solo per articoli accessibili. Tipografia editoriale e classi dei modelli TinyMCE.
- Gli override dei corsi e la modalità Standard sono conservati. Scheda spettacolo dedicata, archivio e pagina autore restano da completare.

## [1.22.0] — Layout moduli Magazine

- Dodici layout alternativi per mod_articles: copertina overlay, notizie laterali, griglia, ultimi articoli, elenco, ritratti, dossier, numerato, temi e tre presentazioni di contenuti correlati selezionati con filtri nativi.
- Nomi con trattino per compatibilità con Joomla 6. Fallback core su Standard, raggruppamenti e solo titoli.
- Test di rendering e responsive, senza modificare i moduli ordinari.

## [1.21.2] — Correzioni Magazine

- Riutilizzati CSS e controller nativi del template per menu laterali e moduli login nelle colonne Magazine.
- Ripristinato il contrasto di voci attive, sottomenu e controlli dell’header chiaro/scuro anche dopo il wrapping JavaScript.
- Uniformati i titoli del menu superiore; mantenuti i box Atlas/CTA senza doppia cornice.
- Test browser con markup dei moduli Joomla, stati attivi e sottomenu, login e modalità responsive.

## [1.21.1] — Anteprima Magazine

- L'installer crea automaticamente uno stile nativo Joomla separato per Magazine, mantenendo gli stili Standard e quelli Magazine già esistenti.
- Nessuna modifica al default del sito, alle assegnazioni menu o ai parametri salvati; le nuove installazioni e gli aggiornamenti ripetuti non duplicano gli stili.
- Collaudo nativo di installazione e aggiornamento Joomla 6.

## [1.21.0] — Anteprima di sviluppo Magazine 2.0.0

- Modalità Standard/Magazine a livello di stile Joomla, Standard predefinita.
- Homepage Magazine indipendente dalla home istituzionale, fascia editoriale configurabile e griglia 8+4 con posizioni dedicate.
- CSS Magazine condizionale; sidebar del magazine determinata dal contenuto effettivamente renderizzato.
- Nessuna modifica agli override di articoli/corsi/categorie esistenti. Accettazione visiva definitiva e nuovi layout moduli nella milestone 2.0.0.

## [1.20.3] — 2026-11-25

- Rimossa la cornice generica dei moduli solo quando contiene un box editoriale Opera+ CTA o Atlas.
- Esclusi i pulsanti editoriali e i crediti Atlas dal colore forzato dei link della sidebar.
- Invariato il chrome degli altri moduli Joomla.
- Aggiunto collaudo browser del chrome e generazione automatica dello ZIP; rimosse dal manifest due immagini di anteprima non presenti nel repository.

## [1.20.2] — 2026-10-29

- Corretta la formattazione degli alert di sistema Joomla (successo, errore, avviso e informazione).
- Eliminati i riquadri annidati e migliorato il pulsante di chiusura senza modificare il componente Joomla.

## [1.20.1] — 2026-10-29

- Corretto il pacchetto installabile includendo la cartella `tools/` dichiarata nel manifest.
- Verificata la corrispondenza tra file e cartelle indicati nel manifest e contenuto dello ZIP.

## [1.20.0] — 2026-10-29

- Impostata a **48 px** la dimensione massima predefinita dell'H1 del contenuto, indipendente dall'H1 dell'hero.
- Riorganizzata la scheda **Documentazione** del backend per funzionalità, eliminando le note di versione.
- Riscritta `GUIDA_STILI.md` come guida operativa alle classi CSS pubbliche e alle impostazioni Joomla.

## [1.19.0] — 2026-10-29

- Riorganizzato il README e separato il changelog dalla documentazione d'uso.
- Migliorati gli identificativi DOM e rimossi assegnamenti ridondanti nel JavaScript dei menu laterali.
- Aggiunto uno script di controllo statico per manifest, traduzioni, asset e pacchetto.
- Privilegiate modifiche conservative per ridurre il rischio di regressioni grafiche.

## [1.18.1] — 2026-10-28

- Corretto l'accesso al database Joomla per recuperare l'immagine Open Graph degli articoli.
- Gestite le eccezioni del recupero metadati senza bloccare la visualizzazione delle pagine.

## [1.18.0] — 2026-10-28

- Aggiunto nella scheda **Branding** il campo favicon.
- Aggiunta l'immagine Open Graph predefinita, come fallback rispetto alle immagini specifiche di pagine e articoli.

## [1.17.0]

- Riunita la documentazione del backend in un'unica scheda **Documentazione**.
- Rinominate le schede delle impostazioni in **Titoli** e **Navigazione**.
- Aggiornati descrizione, autore e sito dell'autore del template.
- Aggiunti i file PNG per l'anteprima del template nell'amministrazione.

## [1.16.0]

- Ripristinata la stringa lingua `TPL_OPERAPLUS_DISCOVER_COURSE` per il collegamento al dettaglio del corso.
- Documentate le costanti di traduzione personalizzabili.
- Ridotta la spaziatura superiore delle pagine interne.

## [1.15.0]

- Corretti i contrasti dell'hero, delle superfici chiare e del modulo Login.
- Mostrate le copertine introduttive dei corsi senza ritaglio.
- Compattate ulteriormente le voci dei sottomenu laterali.
- Utilizzata temporaneamente la stringa nativa Joomla per il collegamento al corso; scelta rivista nella 1.16.0.

## [1.14.0]

- Rimossa l'etichetta editoriale fissa dal dettaglio del corso: il nome della categoria è ricavato da Joomla.
- Portate le etichette dell'interfaccia nei file lingua.
- Riviste proporzioni e spaziature del catalogo corsi.
- Uniformato l'allineamento delle voci della navigazione orizzontale.

## [1.13.0]

- Introdotto l'override del singolo articolo per la categoria con alias `corsi`, utilizzando titolo, autore alias, immagini e tag Joomla.
- Corretto il contrasto dei moduli nelle sidebar con tema chiaro.
- Rivisto il posizionamento del mega menu.
- Raffinati gli stili del pre-footer e dei componenti Joomla.

## [1.12.0]

- Adottato il tema chiaro come impostazione predefinita del contenuto.
- Aggiornati pre-footer, form e spaziature delle pagine interne.
- Ritoccato il posizionamento del mega menu.

## [1.11.0]

- Introdotta la variante cromatica chiara assegnabile tramite gli stili Joomla.
- Creato l'override del blog di categoria `corsi` con copertina, titolo, autore, tag e collegamento.
- Stilizzati breadcrumb, messaggi Joomla e modulo pre-footer.
- Migliorato il contenimento del mega menu nella finestra.

## [1.10.0]

- Compattati i menu delle sidebar e i livelli annidati.
- Aggiunti margini di sicurezza nel posizionamento del mega menu.
- Aggiornata la guida del backend e avviato il versionamento dei sorgenti su GitHub.

## [1.9.0]

- Sostituito il simbolo di espansione del menu orizzontale con un chevron.
- Ridotte le distanze verticali nei menu laterali.
- Migliorata la navigazione con livelli espandibili e ramo attivo.
- Rimossi i controlli decorativi superflui accanto alla password nel modulo Login.

## [1.8.0]

- Migliorata la gestione del campo password nel modulo Login.
- Introdotti controlli separati per espandere i livelli del menu laterale, mantenendo navigabili i collegamenti padre.

## [1.7.0]

- Corretto il posizionamento del mega menu.
- Migliorata la leggibilità del modulo Login e della checkbox “Remember me”.
- Riorganizzata la guida operativa nel backend.

## [1.6.0]

- Aggiunti dropdown multilivello e mega menu a colonne.
- Migliorata la tipografia dei corsi e aggiornata la guida del backend.

## [1.5.0]

- Migliorati menu orizzontale, Login e pulsanti.
- Resa configurabile la dimensione dei titoli H1–H5 e dell'hero.
- Introdotta la guida agli stili nelle impostazioni del template.

## [1.4.0]

- Adottato il contenitore Joomla `html5` per i moduli delle sidebar.
- Uniformati gli stili dei moduli nativi Menu, Login, Ricerca e delle form.
- Aggiunti componenti editoriali riutilizzabili per corsi, lezioni e contenuti.
- Confermato che il template non crea automaticamente articoli o moduli Joomla.
