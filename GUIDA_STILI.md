# Opera+ — Guida operativa alle funzionalità e agli stili

Questa guida descrive **come configurare Joomla e usare le classi CSS**. Non è un changelog: la cronologia delle release si trova in [CHANGELOG.md](CHANGELOG.md). Nel backend Joomla è disponibile una sintesi per argomenti nella scheda **Documentazione** dello stile del template.

## Configurazione e tipografia

- **Branding:** logo, footer, favicon PNG/SVG o percorso ICO, immagine Open Graph predefinita. Dimensione OG consigliata: 1200×630 px.
- **Aspetto:** stile chiaro/scuro e larghezza del contenitore. Si possono assegnare stili Joomla differenti a voci di menu differenti.
- **Titoli:** H1–H5 del contenuto e H1 Hero sono **due impostazioni distinte**. Il valore predefinito H1 nel corpo pagina è **48 px**. Gli stili già configurati conservano il valore salvato.
- **Navigazione:** mega menu, colonne, larghezza e modalità apertura.

## Moduli e navigazione Joomla

- `menu`: modulo nativo **Menu**, titolo nascosto, visualizzazione figli attiva. Per mega menu aggiungere `op-mega` in **Tipo link → Classe CSS collegamento** sulla voce padre; secondo livello = colonne, terzo = collegamenti.
- `sidebar-left` e `sidebar-right`: moduli Menu, Login e Ricerca già stilizzati, senza HTML personalizzato.
- `hero`: modulo Personalizzato assegnato solo alla Home, con titolo del modulo nascosto. Logo in Branding o modulo nella posizione `hero-side`.
- `breadcrumb`: modulo nativo **Percorso di navigazione**.
- `pre-footer`: modulo Personalizzato con titolo, testo e CTA `.op-button`.
- `main-top`, `main-bottom`, `courses`, `story`, `mission`, `schools`, `association`, `contacts`: posizioni editoriali.

## Immagini degli articoli Magazine

In **Aspetto → Magazine → Immagine introduttiva come fallback** (attivo per impostazione predefinita), basta selezionare l’immagine introduttiva. Il singolo articolo usa quella stessa immagine, con testo alternativo e didascalia, se manca l’immagine articolo completo. Una copertina completa esplicita ha sempre precedenza. Il fallback è solo di visualizzazione, anche per gli articoli già pubblicati: nessuna modifica al database, ai file, allo stile Standard o ai corsi. Disattivando l’opzione si ripristina la resa nativa; la priorità Open Graph preesistente (completa, introduttiva, salvo metadati SEO espliciti) resta invariata.

## Corsi: utilizzare gli articoli di Joomla

Crea una categoria alias `corsi` e una voce di menu **Blog di categoria**. Per ogni articolo usa Titolo, Alias autore (compositore), Immagine introduttiva, Immagine articolo completo, Tag e contenuto. Gli override del template leggono questi campi automaticamente; il nome della categoria rispetta le opzioni native. Il collegamento alla scheda usa `TPL_OPERAPLUS_DISCOVER_COURSE`. Le copertine non vengono ritagliate.

## Catalogo delle classi CSS riutilizzabili

| Classe | Quando utilizzarla |
|---|---|
| `.op-container` | Contenuto centrato alla larghezza massima |
| `.op-section`, `.op-section-alt` | Sezione con spaziatura e variante di sfondo |
| `.op-split`, `.op-split--reverse` | Testo e media affiancati, anche invertiti |
| `.op-grid-2`, `.op-grid-3`, `.op-grid-4`, `.op-cards` | Griglie responsive di due, tre o quattro colonne e card |
| `.op-editorial-grid`, `.op-editorial-main`, `.op-editorial-aside` | Impaginazione editoriale a colonne 7/5 |
| `.op-section-heading` | Titolo e introduzione della sezione affiancati |
| `.op-card` | Card generica |
| `.op-panel-light`, `.op-panel-dark`, `.op-panel-bordeaux` | Riquadri tematici con colori preimpostati |
| `.op-eyebrow`, `.op-kicker`, `.op-overline` | Soprattitoli in maiuscolo |
| `.op-display` | Titolo grande decorativo |
| `.op-lead` | Testo introduttivo più evidente |
| `.op-quote` | Citazione editoriale |
| `.op-number`, `.op-stat` | Numeri o indicatori in evidenza |
| `.op-button`, `.op-button--outline` | CTA principale e variante con bordo; usare insieme per la variante |
| `.op-tag`, `.op-course-tag`, `.op-pill`, `.op-pill-list` | Etichette, tag e gruppi di pillole |
| `.op-media` | Media con rapporto dimensionale e ritaglio: **non** usare per copertine da mostrare integralmente |
| `.op-divider`, `.op-rule` | Separatori |
| `.op-course-intro` | Apertura editoriale di un corso |
| `.op-course-feature`, `.op-course-feature__art`, `.op-course-feature__body` | Copertina e testo affiancati in un modulo personalizzato |
| `.op-course-meta`, `.op-course-status`, `.op-course-note` | Metadati, stato e avvisi editoriali |
| `.op-course-chapters`, `.op-course-chapter`, `.op-course-lessons` | Elenco capitoli e lezioni |
| `.op-course-cta` | Invito all’azione conclusivo |

**Classi interne, da non copiare nei moduli:** `.op-course-index*`, `.op-course-item*`, `.op-course-detail*`, `.op-sidebar`, `.op-navigation`, `.op-side-*`, `.op-has-mega`. Sono gestite automaticamente dagli override o dal template.

## Esempio HTML per un modulo Personalizzato

```html
<p class="op-eyebrow">IL PROGETTO</p>
<h2>Scopri Opera+</h2>
<p class="op-lead">Un percorso di ascolto.</p>
<a class="op-button" href="/corsi/">Scopri i corsi</a>
```

Per la homepage usa la posizione `hero`, un `h1`, `.op-hero-lead`, `.op-eyebrow` e `.op-button`. Non usare direttamente stili inline per la dimensione dei titoli; si configurano nella scheda Titoli.

## Metadati e social

La favicon e l’immagine Open Graph fallback si scelgono nella scheda Branding. Per l’immagine OG, precedenza: metadati SEO già presenti, immagine specifica del menu se esistente, immagine introduttiva/completa dell’articolo, fallback del template.

## Traduzioni

Per personalizzare un testo usa **Sistema → Lingue → Sostituzioni lingua**. Le principali costanti sono:

| Costante | Utilizzo |
|---|---|
| `TPL_OPERAPLUS_DISCOVER_COURSE` | Pulsante dettaglio corso |
| `TPL_OPERAPLUS_NO_COURSES` | Nessun corso disponibile |
| `TPL_OPERAPLUS_SKIP` | Salta al contenuto |
| `TPL_OPERAPLUS_MENU` | Etichetta accessibile della navigazione |
| `TPL_OPERAPLUS_XML_DESCRIPTION` | Descrizione nell’amministrazione |
| `TPL_OPERAPLUS_FAVICON`, `TPL_OPERAPLUS_FAVICON_PATH`, `TPL_OPERAPLUS_OG_IMAGE` | Etichette Branding e relativi campi `_DESC` |
| `TPL_OPERAPLUS_BRANDING`, `TPL_OPERAPLUS_APPEARANCE`, `TPL_OPERAPLUS_ACCENT`, `TPL_OPERAPLUS_BACKGROUND`, `TPL_OPERAPLUS_CONTAINER`, `TPL_OPERAPLUS_STICKY` | Etichette dei parametri amministrativi |
| `TPL_OPERAPLUS_LOGO`, `TPL_OPERAPLUS_BRAND_TEXT`, `TPL_OPERAPLUS_TAGLINE` | Etichette di branding e testi |

Per **l’elenco esatto di tutte le chiavi**, consultare `language/it-IT/tpl_operaplus.ini`, `language/en-GB/tpl_operaplus.ini` e i rispettivi file `.sys.ini`.

## Nota di manutenzione

Documentare ogni nuova classe riutilizzabile, campo backend e stringa lingua in questa guida e nella scheda Documentazione del template. Le informazioni sulle release appartengono esclusivamente al changelog.


## Messaggi di sistema Joomla

I messaggi di sistema sono gestiti dal componente nativo Joomla tramite `<jdoc:include type="message" />` e `<joomla-alert>`. Il template applica automaticamente stili coerenti a `success`, `danger`/`error`, `warning`, `info`/`notice`. Non occorrono override o classi personalizzate per Login, Logout e altri messaggi Joomla. Il controllo di chiusura resta gestito da Joomla.
### Moduli editoriali autonomi
I contenitori con `.op-cta-shell` e `.op-atlas-module` come figli diretti (anche nel `.card-body`) non ricevono la seconda cornice del template. I moduli ordinari conservano il proprio stile. Pubblicare i box con titolo modulo nascosto. La gestione della sidebar vuota rimane un requisito separato da collaudare.

## Stile Magazine
Dalla 1.21.1 l'installer crea lo stile nativo Opera+ – Magazine se non ne esiste già uno di tipo Magazine. In Sistema → Stili template sito apri lo stile Magazine già creato (non occorre duplicarlo), seleziona la voce di menu della homepage Magazine, configura il titolo, sottotitolo e una tua immagine autorizzata per la fascia. Assegna lo stile ai menu editoriali. Mantieni lo stile Standard per gli altri menu. Gli stili preesistenti, il default del sito e le assegnazioni dei menu non sono modificati dall'installer. Non cambiare il default globale. Dalla 2.0.0-rc.3 non esiste più il selettore Standard/Magazine; il tipo è conservato internamente, anche se lo stile viene rinominato. Le opzioni editoriali sono mostrate in Aspetto solo nello stile Magazine. Le posizioni `magazine-cover` / `magazine-news`, `magazine-featured` / `magazine-featured-aside`, `magazine-reviews` / `magazine-reviews-aside`, `magazine-interviews` / `magazine-interviews-aside`, `magazine-dossier` / `magazine-dossier-aside`, `magazine-insights` / `magazine-insights-aside`, `magazine-latest` / `magazine-latest-aside` sono coppie main/aside con asse comune. Titoli tramite impostazioni native dei moduli. Nelle pagine interne `magazine-sidebar` e `sidebar-right` costituiscono la colonna laterale; sidebar sinistra e sezioni istituzionali restano Standard. Una colonna senza output non viene renderizzata, e le pagine interne senza sidebar occupano tutta la larghezza. La homepage senza moduli mostra il componente nativo. I layout editoriali dei contenuti e il collaudo visuale finale seguono nella milestone 2.0.0.

Dalla 1.21.2 le colonne Magazine riutilizzano il chrome e il controller dei menu laterali Standard. Menu e login mantengono formattazione, interazione e contrasto; le regole dedicate al magazine correggono gli stati attivi e le frecce della navigazione chiara. Atlas e CTA conservano il pannello autonomo già approvato.

## Moduli articoli Magazine (1.22.0)
Crea moduli nativi Articoli (`mod_articles`), assegnali alle voci di menu Magazine e scegli in Avanzate → Layout `operaplus:magazine-*`. Copertina: `magazine-cover` in posizione `magazine-cover`, numero 1, titolo modulo nascosto, immagine intro/full, link titolo. Notizie: `magazine-sidebar` in `magazine-news`, numero 3. In evidenza: `magazine-grid` in `magazine-featured`, 2–4 colonne, numero configurabile. Sezioni: `magazine-list`, `magazine-portraits`, `magazine-dossier`, `magazine-latest`, `magazine-ranked`, `magazine-topics`; `magazine-related-sidebar`, `magazine-related-horizontal`, `magazine-related-compact` presentano articoli selezionati con i filtri nativi, senza nuovo algoritmo di correlazione. Le impostazioni Joomla governano immagini, categoria, autore, data, link e numero. Estratti in testo semplice, omessi nelle varianti compatte; raggruppamenti e solo titoli mantengono il layout core. Non sono creati automaticamente moduli o contenuti.

## Pagine Magazine (1.23.0)
Nelle voci di menu Articoli seleziona i tipi Magazine griglia, elenco, dossier (categoria), o articolo, approfondimento, intervista, recensione (articolo singolo). Assegna lo stile Magazine. Il normale blog e articolo in Magazine usano griglia e articolo; Standard e corsi mantengono gli override precedenti. Configura le opzioni Joomla native per titoli, immagini, metadati, paginazione, tag e campi. In Aspetto dello stile Magazine: tempo di lettura, parole/minuto e fondo opzionale del primo elemento dell’elenco. Gli articoli possono scegliere layout alternativo nelle opzioni articolo; l'assegnazione del menu ha la precedenza Joomla. I campi di recensione pubblicati vengono stilizzati; la scheda spettacolo strutturata non è ancora completa. Longform usa l'indice nativo se disponibile. Nessuna duplicazione manuale del testo introduttivo.

## Archivio, autore e recensioni (1.24.0)
Archivio: voce Articoli → Magazine – Archivio, stile Magazine, categorie e filtro titolo attivo. L'archivio nativo mostra gli articoli Joomla archiviati, non tutti gli articoli pubblicati; non cambiare lo stato dei contenuti per ottenere un archivio editoriale generale. Autore: crea un contatto pubblico con nome, immagine, ruolo e biografia (Altre informazioni), collegato all'utente Joomla. Voce Contatti → Magazine – Autore, stile Magazine; attiva mostra immagine, posizione, altre informazioni, articoli e numero articoli. Il modello articoli filtra per ID utente (non alias autore), pubblicazione, lingua e accesso a categoria/articolo; mostra solo gli ultimi articoli pubblicati, non un archivio paginato completo. Configura il link autore nativo tramite il plugin Contenuti – Contatto e una voce di menu dedicata. Nessun dato del profilo utente o recapito viene mostrato nel layout autore. Recensioni: crea campi articolo di tipo Testo (o Area di testo per cast e crediti), facoltativi, pubblicati, solo categorie recensioni, visualizzazione automatica Non visualizzare. Nomi esatti: `review-opera`, `review-composer`, `review-theatre`, `review-city`, `review-date` (ISO YYYY-MM-DD), `review-season`, `review-conductor`, `review-director`, `review-orchestra`, `review-chorus`, `review-cast`, `review-credits`. Usa `magazine-review`: la scheda mostra i soli campi compilati e accessibili, senza doppia visualizzazione; data della recita separata dai metadati Joomla. Le associazioni Atlas continuano a usare i campi esistenti e il modulo contestuale. Non vengono creati automaticamente campi, contatti o menu.

## Layout aggiuntivi (1.25.0)
Nei moduli Articoli scegli `operaplus:magazine-carousel` per lo scorrimento orizzontale manuale (2–4 schede affiancate su desktop, 2 su tablet, 1 su mobile), oppure `operaplus:magazine-mosaic` per una prima scheda a tutta larghezza e le successive a due colonne, una su mobile. Il carosello non avanza automaticamente; funziona anche senza JavaScript con scorrimento nativo, e mostra i pulsanti solo se necessario. Nessuna modifica a selezione, ordinamento e ACL Joomla. Entrambi i layout mantengono il fallback Standard.

## Integrazioni editoriali (1.26.0)
Installa o aggiorna il pacchetto Opera+ Extensions 1.0.0; non installare copie dei singoli moduli se già gestiti dal pacchetto. Per newsletter usa il modulo Opera+ CTA: varianti Chiara (rosata), Scura (bordeaux), Orizzontale (in `main-bottom` o altra posizione larga); titolo, descrizione, busta, filigrana e URL di iscrizione configurabili. Il modulo non raccoglie indirizzi; collega alla pagina di iscrizione reale. Nascondi il titolo del modulo se il box contiene già il proprio titolo. Per Atlas usa Opera+ Atlas in `magazine-sidebar` o in una posizione `-aside`, modalità contestuale con `atlas-entities` e facoltativo `atlas-primary`, visualizzazione automatica dei campi disabilitata. Mantieni Nascondi se vuoto attivo: Joomla non genera il chrome se il contenuto è vuoto e il template Magazine collassa la sidebar quando nessun altro modulo produce output. Disattivandolo, compare il messaggio nativo; la modalità manuale continua ad accettare riferimenti stabili. Crediti e cache sono gestiti dalle Extensions, non dal template.

### TinyMCE
Abilita il plugin Opera+ Templates (editors-xtd) e consenti i pulsanti CMS nel set TinyMCE dei redattori. Dal pulsante Opera+ scegli Articolo, Intervista, Recensione, Approfondimento, Dossier o Notizia. Per gli stili selezionabili, in Sistema → Plugin → Editor - TinyMCE, nel set interessato, abilita CSS del template; se Opera+ non è il template predefinito del sito o il file non viene trovato, imposta il campo File CSS personalizzato al **URL HTTPS completo** del tuo sito seguito da `/media/templates/site/operaplus/css/editor.css` (includi l'eventuale sottocartella Joomla). Il file contiene solo classi editoriali, non la grafica della shell. Nel menu Stili/Formats seleziona il paragrafo e applica `op-editorial-lead`, `op-interview-question` o `op-interview-answer`; rimuovi il formato precedente prima di cambiarlo. Il plugin importcss di TinyMCE ricava le classi dal CSS; il set deve mostrare il menu Stili. Non alterare i filtri HTML globali. Le stesse classi sono riconosciute nel frontend Magazine; in Standard non cambiano gli articoli esistenti. Verifica il risultato anche con un articolo salvato. Non viene modificata automaticamente la configurazione editor.

## SEO e prestazioni (1.27.0)
Imposta titolo e descrizione nelle voci di menu e negli articoli Joomla; nel campo Immagine Open Graph di fallback scegli una foto autorizzata (consigliata 1200×630 px). Nei dettagli articolo la foto completa precede la foto intro, poi immagine menu e fallback. Le proprietà già impostate tramite API documento da Joomla/plugin non sono sovrascritte; un canonical esistente è preservato, altrimenti si usa il percorso richiesto senza i soli parametri di tracking noti, mantenendo paginazione, filtri e lingua. Non è un motore di deduplicazione delle route SEF alternative: configura il plugin SEF/SEO per canonical editoriali specifiche. Twitter usa la card grande se disponibile una foto e il fallback Open Graph. Nessuna query aggiuntiva per l'immagine articolo. In Aspetto → Caricamento caratteri, Automatico mantiene Manrope locale sullo Standard e usa font di sistema nel Magazine; scegli Manrope (locale) per utilizzarlo anche nel Magazine oppure Solo sistema per non caricare il font web. Dalla 2.2.5 nessuna modalità richiede Google Fonts; le preferenze esistenti vengono rispettate. Il serif Georgia resta invariato. Usa immagini ottimizzate e dimensionate prima del caricamento; il template non genera miniature né converte automaticamente in WebP. Verifica Core Web Vitals e anteprime social su staging.

## Parametri grafici Magazine (1.28.0)
Nel solo stile Magazine, Aspetto: Proporzioni immagini (16:10 predefinito, 16:9, 1:1), Oscuramento copertina (classico o più marcato), Separatori editoriali (sì/no). Non cambiano ritratti, miniature compatte e mosaico; metadati, numero articoli, colonne e titoli si governano nei moduli o nelle voci di menu native. Le impostazioni restano locali allo stile e non modificano i contenuti. Vedi le guide [amministratore](docs/magazine/ADMIN_GUIDE.md) e [redattore](docs/magazine/EDITOR_GUIDE.md).

### Fascia editoriale delle pagine interne (RC10)

Nella voce di menu editoriale: Visualizzazione pagina → Mostra intestazione pagina = Sì; Intestazione pagina personalizzata oppure titolo menu. La fascia sostituisce l'intestazione nativa visibile e usa l'immagine generale dello stile. Il plugin Sistema – Opera+ Fascia editoriale (Extensions 1.0.2, da abilitare) aggiunge immagine locale, sottotitolo e altezza compatta/normale. Vale per menu diretti categoria Magazine, articolo, archivio Magazine e autore Magazine; non si eredita su dettagli collegati dalla categoria. Homepage e Standard invariati.

RC11: pubblicare il normale modulo Percorso di navigazione nella posizione `breadcrumb`. In Magazine viene visualizzato nella fascia sfumata, anche senza intestazione pagina; rispetta le assegnazioni del modulo. In Standard resta invariato. La scheda spettacolo è in fondo al testo della recensione; i metadati articolo rispettano le opzioni Joomla.

## Doppia navigazione Magazine

- Creare un menu Joomla **Ecosistema** con Home, Corsi (quando disponibile), Atlas e Osservatorio. Usare Alias voce di menu per le destinazioni Joomla canoniche e URL per le applicazioni autonome, nella stessa scheda.
- Pubblicare un modulo Menu nativo in `magazine-topnav`, titolo nascosto, solo primo livello, assegnato a tutte le pagine Magazine. Il menu editoriale continua a usare `menu`; assegnare il menu istituzionale esclusivamente alle pagine Standard. Impostare la voce homepage Magazine in Aspetto per il link del logo.
- Desktop: collegamenti compatti in alto a destra; mobile (fino a 900 px): un solo hamburger con gruppo editoriale seguito dal gruppo ecosistema. Nessun menu aggiuntivo per mobile. Se il modulo non produce contenuto la posizione scompare. Standard non renderizza la posizione.

## Homepage istituzionale (2.2.1)

Le fasce Standard della Home usano automaticamente spaziatura compatta e palette differenziate: servizi e scuole chiare, missione e contatti avorio, associazione antracite con pannello bordeaux. Non duplicare lo stile né aggiungere CSS inline. In `schools` aggiungere alle tre card rispettivamente `op-icon-education`, `op-icon-creativity`, `op-icon-collaboration` (esempio: `<div class="op-card op-icon-education">`). Le icone decorative sono CSS locali; i titoli restano testo accessibile. `op-eyebrow` e `op-button op-button--outline` sono leggibili sui fondi delle fasce; non occorrono modifiche ai moduli già configurati. Il foglio dedicato non è caricato in Magazine o nelle pagine interne.

## Homepage e footer (2.2.2)

Per la fascia Dal Magazine pubblicare un modulo nativo Articoli in `featured`, solo Home. In Avanzate → Layout scegliere `operaplus:homepage-grid`, titolo modulo visibile, 3 articoli, 3 colonne, immagine introduttiva, titolo collegato, categoria, data ed estratto facoltativi. I filtri, ACL, ordinamento e contenuti rimangono nativi; layout Magazine esistenti invariati. Il nuovo layout usa il renderer editoriale comune e il CSS della Home Standard; altrove usa il fallback Joomla. In Branding, denominazione, codice fiscale, sede legale, email, PEC e claim del footer sono facoltativi: se vuoti, non vengono visualizzati; i valori già salvati non sono modificati. Verificare entrambi gli stili. Nessun modulo viene pubblicato automaticamente.

## Fascia editoriale Home (2.2.3)

La posizione `featured` della homepage Standard usa il chrome nativo `html5` e una palette rosa cipria dedicata. Nel modulo Dal Magazine con layout `homepage-grid` impostare Mostra titolo = Sì, tag intestazione H2 (scheda Avanzate) e tag modulo div. Il titolo non è hardcoded e rispetta la configurazione Joomla; se Mostra titolo = No non viene generato. Per il collegamento finale è possibile aggiungere un modulo Personalizzato nella stessa posizione, ordinato dopo gli articoli, senza titolo, con `<p class="op-home-magazine-link"><a class="op-button" href="/magazine">Esplora il Magazine &rarr;</a></p>` (usare il percorso effettivo del menu Magazine). Nessun link è imposto dal template.

### Rifinitura fascia editoriale (2.2.4)

Un filetto bordeaux di 4 px separa `featured` dalla fascia precedente. Nel modulo Dal Magazine, verificare Mostra titolo = Sì e, in Avanzate, Stile modulo = Ereditato o chrome `html5`, tag intestazione H2 e tag modulo div. Lo stile modulo esplicito di Joomla può sovrascrivere il chrome della posizione. Non confondere Stile modulo e Layout (`homepage-grid`).


## Formazione con JD Learn

Quando la pagina usa il componente JD Learn (com_jlms), il template carica gli asset dedicati dell’area corsi. Le regole sono circoscritte agli ID e alle classi pubbliche del componente e si accordano con la palette Standard Opera+; le pagine Magazine non ricevono questi asset.

Il template contiene override Joomla per tutte le viste frontend principali di JD Learn: catalogo e categorie, scheda corso, aula, dashboard e area personale, percorsi, docenti, attestati, preferenze, quiz, anteprima pubblica e revoca del consenso. Ogni radice conserva gli ID e le classi originali del componente e aggiunge una classe Opera+ `.op-jdlearn-page--<vista>` per personalizzazioni mirate. I layout includono anche i frammenti dashboard usati dai template tramite `require`; questi non sono layout Joomla indipendenti.

Nel catalogo corsi e nelle categorie, i form `#jlms-catalog-filters` e `#jlms-category-catalog-filters` sono avvolti in `details/summary` nativi, inizialmente compatti e aperti se una selezione è attiva. La struttura funziona senza JavaScript. Filtri, nomi dei parametri, routing, ACL, invio GET, paginazione, iscrizioni e tracciamento restano gestiti da JD Learn. Le classi e gli ID pubblici del componente sono mantenuti: gli override vanno riallineati ai template upstream quando JD Learn modifica il markup.


## Opera+ TV

Per la videoteca seleziona la categoria Opera+ TV e i tag dei filtri nello stile template assegnato alla sezione. La vista di categoria usa descrizione Joomla, copertina YouTube e card responsive; l'articolo della categoria usa un override con player ampio. Le classi sono prefissate `op-tv` e gli asset vengono caricati solo in queste viste. Il campo URL e il segnaposto del player sono forniti dal pacchetto Opera+ Extensions.
