/* FAQ, Privacy Policy and Refund Policy. EN and DE side by side.
   Booking, payment and refund facts come from the Terms and Conditions (content/site.json, reservations_terms):
   when the terms change, change them here too. The privacy text describes what this website really does
   (mail-app forms, localStorage, Google Fonts / Maps, Frankfurter rates): update it when a form service,
   analytics or a payment provider is added. */
const MAIL = '<a href="mailto:Info@mongoleitour.com">Info@mongoleitour.com</a>';

export const FAQ = {
  title: { en: 'Frequently Asked Questions', de: 'Häufig gestellte Fragen' },
  groups: [
    { en: 'Booking and payment', de: 'Buchung und Zahlung', items: [
      { en: ['How do I book a tour?', `<p>Choose a tour, pick your dates and number of travellers, and send us the request. It is only a request, no payment is due at that point. We reply by email. You can also write to ${MAIL} or on <a href="https://wa.me/97689848514">WhatsApp</a>.</p>`],
        de: ['Wie buche ich eine Reise?', `<p>Wählen Sie eine Reise, Ihre Reisedaten und die Anzahl der Reisenden und senden Sie uns die Anfrage. Es ist nur eine Anfrage, eine Zahlung ist zu diesem Zeitpunkt nicht fällig. Wir antworten per E-Mail. Sie können auch an ${MAIL} oder per <a href="https://wa.me/97689848514">WhatsApp</a> schreiben.</p>`] },
      { en: ['When do I have to pay?', '<p>A deposit of 50% of the tour price confirms your reservation. The balance is due 21 days before departure.</p>'],
        de: ['Wann muss ich bezahlen?', '<p>Mit einer Anzahlung von 50 % des Reisepreises wird Ihre Reservierung bestätigt. Der Restbetrag ist 21 Tage vor Reisebeginn fällig.</p>'] },
      { en: ['In which currency are the prices?', '<p>Our prices are in euro. The currency menu at the top of the page converts them with daily reference rates, so amounts in other currencies are a guide only.</p>'],
        de: ['In welcher Währung sind die Preise angegeben?', '<p>Unsere Preise sind in Euro. Das Währungsmenü oben auf der Seite rechnet sie mit täglichen Referenzkursen um, Beträge in anderen Währungen dienen daher nur zur Orientierung.</p>'] },
      { en: ['I am travelling alone. What does that mean for the price?', '<p>Prices are based on two people sharing a room or ger. If you travel alone, we assign you a roommate of the same gender, or you can have a room to yourself and pay the single supplement.</p>'],
        de: ['Ich reise allein. Was bedeutet das für den Preis?', '<p>Die Preise gelten bei zwei Personen pro Zimmer oder Jurte. Wenn Sie allein reisen, weisen wir Ihnen eine Zimmerpartnerin oder einen Zimmerpartner desselben Geschlechts zu, oder Sie wohnen gegen Einzelzimmerzuschlag allein.</p>'] }
    ] },
    { en: 'Changes and cancellation', de: 'Änderungen und Stornierung', items: [
      { en: ['Can I change my tour after booking?', '<p>Yes, send us your request in writing. We do our best to make it possible but cannot guarantee it, and a change can cost extra. Any extra cost is payable within 7 days of our notice and no later than 14 days before the service.</p>'],
        de: ['Kann ich meine Reise nach der Buchung ändern?', '<p>Ja, bitte senden Sie uns Ihren Wunsch schriftlich. Wir bemühen uns, ihn zu erfüllen, können es aber nicht garantieren, und eine Änderung kann zusätzlich kosten. Zusatzkosten sind innerhalb von 7 Tagen nach unserer Mitteilung und spätestens 14 Tage vor der Leistung zu zahlen.</p>'] },
      { en: ['What happens if I have to cancel?', '<p>Please tell us in writing. The cancellation charge depends on the services you booked. We can also help you move to another trip in the same calendar year. See our <a href="/refund/">Refund Policy</a>.</p>'],
        de: ['Was passiert, wenn ich stornieren muss?', '<p>Bitte teilen Sie uns das schriftlich mit. Die Stornogebühr hängt von den gebuchten Leistungen ab. Gern helfen wir Ihnen auch, auf eine andere Reise im selben Kalenderjahr umzubuchen. Siehe <a href="/refund/">Rückerstattung</a>.</p>'] },
      { en: ['What if you cancel the tour?', '<p>We refund all payments we have received from you.</p>'],
        de: ['Was ist, wenn Sie die Reise absagen?', '<p>Wir erstatten alle Zahlungen, die wir von Ihnen erhalten haben.</p>'] }
    ] },
    { en: 'Travelling in Mongolia', de: 'Unterwegs in der Mongolei', items: [
      { en: ['When is the best time to travel?', '<p>Summer, from June to August, often brings 25–35 °C by day, with cooler nights and short showers. Autumn is considered one of the best times, with clear skies and pleasant temperatures. Winter is long, dry and extremely cold, with temperatures below −30 °C. More on the <a href="/blog/information-about-the-weather/">weather in Mongolia</a>.</p>'],
        de: ['Wann ist die beste Reisezeit?', '<p>Im Sommer, von Juni bis August, sind es tagsüber oft 25–35 °C, bei kühleren Nächten und kurzen Schauern. Der Herbst gilt mit klarem Himmel und angenehmen Temperaturen als eine der besten Reisezeiten. Der Winter ist lang, trocken und extrem kalt, mit Temperaturen unter −30 °C. Mehr zum <a href="/blog/information-about-the-weather/">Wetter in der Mongolei</a>.</p>'] },
      { en: ['What should I pack?', '<p>Both warm and light clothing, whatever the season: days and nights differ a lot and the weather can change suddenly. You are responsible for bringing suitable clothing and equipment, so ask us if you are unsure what your tour needs.</p>'],
        de: ['Was soll ich einpacken?', '<p>Zu jeder Jahreszeit warme und leichte Kleidung: Tag und Nacht unterscheiden sich stark, und das Wetter kann plötzlich umschlagen. Für geeignete Kleidung und Ausrüstung sind Sie selbst verantwortlich. Fragen Sie uns, wenn Sie unsicher sind, was Ihre Reise erfordert.</p>'] },
      { en: ['Where will I sleep?', '<p>Depending on the tour: in ger camps, hotels, guest houses, tents or with a nomadic family. See <a href="/stay/">where you will stay</a>.</p>'],
        de: ['Wo werde ich übernachten?', '<p>Je nach Reise in Jurtencamps, Hotels, Gästehäusern, Zelten oder bei einer Nomadenfamilie. Siehe <a href="/stay/">Unterkünfte</a>.</p>'] },
      { en: ['What are the currency and time zone?', '<p>The currency is the Mongolian tugrik (MNT). Most of the country is 8 hours ahead of GMT; the western provinces of Khovd, Uvs and Bayan-Ulgii are 7 hours ahead.</p>'],
        de: ['Welche Währung und Zeitzone gelten?', '<p>Die Währung ist der mongolische Tugrik (MNT). Der größte Teil des Landes liegt 8 Stunden vor GMT, die westlichen Provinzen Khovd, Uvs und Bajan-Ulgii 7 Stunden.</p>'] }
    ] }
  ]
};

export const PRIVACY = {
  title: { en: 'Privacy Policy', de: 'Datenschutzerklärung' },
  en: `<p>This page explains which personal data we receive when you use this website or contact us, and what we do with it. Last updated: December 2026.</p>
<h2>Who is responsible</h2>
<p>Mongolei Tour, Sukhbaatar District, 8th Khoroo, 11th Khoroolol, Munkhbul Office 19-305, 211213 Ulaanbaatar, Mongolia. Email: ${MAIL}</p>
<h2>What you send us</h2>
<p>The booking, contact and newsletter forms do not store anything on this website. They open your own email app with a prepared message, and we receive your data only when you send that email. Depending on the form it contains:</p>
<ul><li>your name, email address and phone number</li><li>the tour, travel dates and number of travellers</li><li>your message</li><li>for the newsletter, your email address and country or region</li></ul>
<p>If you write to us on WhatsApp or another messenger, that provider’s own privacy policy applies as well.</p>
<h2>What we use it for</h2>
<p>We use your data to answer you, to plan and carry out your tour, and to send the newsletter if you asked for it. We pass on to hotels, camps, carriers and local partners only what they need to provide your services. We do not sell your data.</p>
<h2>What is saved in your browser</h2>
<p>This website saves your language, your currency and the exchange rates of the day in your browser’s local storage, so that your choice is kept. You can delete them at any time in your browser settings. We do not use advertising or analytics cookies.</p>
<h2>Services from other providers</h2>
<p>When a page loads, your browser connects to the services below and sends them your IP address:</p>
<ul><li>our hosting provider, which delivers the website</li><li>Google Fonts, for the typefaces</li><li>Google Maps, for the map on the contact page; Google may set its own cookies there</li><li>Frankfurter (frankfurter.dev), for the exchange rates</li></ul>
<h2>How long we keep it</h2>
<p>We keep your data for as long as we need it for your request or tour, and for as long as the law requires. You can unsubscribe from the newsletter at any time by email.</p>
<h2>Your rights</h2>
<p>You can ask us which data we hold about you, and have it corrected or deleted. Write to ${MAIL}. If you live in the European Union, you can also complain to your data protection authority.</p>`,
  de: `<p>Diese Seite erklärt, welche personenbezogenen Daten wir erhalten, wenn Sie diese Website nutzen oder uns kontaktieren, und was wir damit tun. Stand: Dezember 2026.</p>
<h2>Verantwortlich</h2>
<p>Mongolei Tour, Sukhbaatar Bezirk, 8. Khoroo, 11. Khoroolol, Munkhbul Office 19-305, 211213 Ulaanbaatar, Mongolei. E-Mail: ${MAIL}</p>
<h2>Was Sie uns senden</h2>
<p>Die Formulare für Buchung, Kontakt und Newsletter speichern nichts auf dieser Website. Sie öffnen Ihr eigenes E-Mail-Programm mit einer vorbereiteten Nachricht, und wir erhalten Ihre Daten erst, wenn Sie diese E-Mail absenden. Je nach Formular enthält sie:</p>
<ul><li>Ihren Namen, Ihre E-Mail-Adresse und Telefonnummer</li><li>die Reise, die Reisedaten und die Anzahl der Reisenden</li><li>Ihre Nachricht</li><li>beim Newsletter Ihre E-Mail-Adresse und Ihr Land oder Ihre Region</li></ul>
<p>Wenn Sie uns über WhatsApp oder einen anderen Messenger schreiben, gilt zusätzlich die Datenschutzerklärung dieses Anbieters.</p>
<h2>Wofür wir die Daten verwenden</h2>
<p>Wir verwenden Ihre Daten, um Ihnen zu antworten, Ihre Reise zu planen und durchzuführen und, falls gewünscht, den Newsletter zu senden. An Hotels, Camps, Transportunternehmen und lokale Partner geben wir nur weiter, was sie für Ihre Leistungen benötigen. Wir verkaufen Ihre Daten nicht.</p>
<h2>Was in Ihrem Browser gespeichert wird</h2>
<p>Diese Website speichert Ihre Sprache, Ihre Währung und die Wechselkurse des Tages im lokalen Speicher Ihres Browsers, damit Ihre Auswahl erhalten bleibt. Sie können sie jederzeit in den Browsereinstellungen löschen. Wir verwenden keine Werbe- oder Analyse-Cookies.</p>
<h2>Dienste anderer Anbieter</h2>
<p>Beim Laden einer Seite verbindet sich Ihr Browser mit den folgenden Diensten und übermittelt ihnen Ihre IP-Adresse:</p>
<ul><li>unserem Hosting-Anbieter, der die Website ausliefert</li><li>Google Fonts für die Schriftarten</li><li>Google Maps für die Karte auf der Kontaktseite; Google kann dort eigene Cookies setzen</li><li>Frankfurter (frankfurter.dev) für die Wechselkurse</li></ul>
<h2>Wie lange wir Daten aufbewahren</h2>
<p>Wir bewahren Ihre Daten so lange auf, wie wir sie für Ihre Anfrage oder Reise benötigen und wie das Gesetz es verlangt. Den Newsletter können Sie jederzeit per E-Mail abbestellen.</p>
<h2>Ihre Rechte</h2>
<p>Sie können erfahren, welche Daten wir über Sie gespeichert haben, und sie berichtigen oder löschen lassen. Schreiben Sie an ${MAIL}. Wenn Sie in der Europäischen Union leben, können Sie sich auch bei Ihrer Datenschutzbehörde beschweren.</p>`
};

export const REFUND = {
  title: { en: 'Refund Policy', de: 'Rückerstattung' },
  en: `<p>This page sums up what our <a href="/terms/">Terms and Conditions</a> say about cancellations and refunds. If the two ever differ, the Terms and Conditions apply.</p>
<h2>Deposit and balance</h2>
<p>A deposit of 50% of the package price is required to confirm a reservation. The balance is due 21 days before departure. If it is not paid on time, we may regard the reservation as cancelled.</p>
<h2>If you cancel</h2>
<p>Please tell us in writing. Cancellation charges vary with the type of service you booked, so ask us which charges apply to your booking. We are also happy to help you transfer to another trip in the same calendar year.</p>
<h2>If we cancel</h2>
<p>We refund all payments received. This constitutes full settlement.</p>
<h2>Changes and unused services</h2>
<p>Refunds for services that are removed from a package or not used cannot be guaranteed. We decide case by case.</p>
<h2>Late arrival or no-show</h2>
<p>If you do not arrive on time or do not check in at a hotel, a no-show charge applies. It varies with the type of service.</p>
<h2>How to ask for a refund</h2>
<p>Write to ${MAIL} with your name, the tour and your travel dates.</p>`,
  de: `<p>Diese Seite fasst zusammen, was unsere <a href="/terms/">Allgemeinen Geschäftsbedingungen</a> zu Stornierungen und Rückerstattungen regeln. Bei Abweichungen gelten die Allgemeinen Geschäftsbedingungen.</p>
<h2>Anzahlung und Restbetrag</h2>
<p>Zur Bestätigung einer Reservierung ist eine Anzahlung von 50 % des Reisepreises erforderlich. Der Restbetrag ist 21 Tage vor Reisebeginn fällig. Wird er nicht fristgerecht bezahlt, können wir die Reservierung als storniert betrachten.</p>
<h2>Wenn Sie stornieren</h2>
<p>Bitte teilen Sie uns das schriftlich mit. Die Stornogebühren variieren je nach Art der gebuchten Leistung. Fragen Sie uns, welche Gebühren für Ihre Buchung gelten. Gern helfen wir Ihnen auch bei der Umbuchung auf eine andere Reise im selben Kalenderjahr.</p>
<h2>Wenn wir stornieren</h2>
<p>Wir erstatten alle erhaltenen Zahlungen. Damit sind alle Ansprüche abgegolten.</p>
<h2>Änderungen und nicht genutzte Leistungen</h2>
<p>Rückerstattungen für gestrichene oder nicht genutzte Leistungen können nicht garantiert werden. Wir entscheiden im Einzelfall.</p>
<h2>Verspätete Ankunft oder Nichterscheinen</h2>
<p>Wenn Sie nicht rechtzeitig ankommen oder nicht im Hotel einchecken, fällt eine No-Show-Gebühr an. Sie variiert je nach Art der Leistung.</p>
<h2>So beantragen Sie eine Rückerstattung</h2>
<p>Schreiben Sie an ${MAIL} und nennen Sie Ihren Namen, die Reise und Ihre Reisedaten.</p>`
};
