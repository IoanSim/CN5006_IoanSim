<?php
session_start();
?>
<!DOCTYPE html>
<html>
    <head>
        <?php include '../../includes/components/head.php'; ?>
        <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css">
        <link rel="stylesheet" href="../assets/css/index.css">
        <title>University</title>
    </head>
    <body>

    <!-- NAVBAR -->
    <?php include '../../includes/components/navbar.php'; ?>

<main>

    <!-- BANNER / HERO -->
    <section class="hero">
        <div class="hero-content">
            <h1>Καλωσορίσατε στο University</h1>
            <p>Αριστεία στην εκπαίδευση, την έρευνα και την καινοτομία.</p>
        </div>
    </section>

    <!-- ABOUT SECTION -->
    <section class="about">
        <h2>Σχετικά με εμάς</h2>
        <p>
            Το Πανεπιστήμιό μας δεσμεύεται στη διαμόρφωση του μέλλοντος 
            μέσω υψηλού επιπέδου εκπαίδευσης και πρωτοποριακής έρευνας.
        </p>
    </section>

    <!-- PROGRAMS SECTION -->
    <section class="programs">
        <div class="programs-inner">
            <div class="programs-header">
                <h2>Σχολές & Προγράμματα</h2>
                <p>
                    Ανακαλύψτε μια ευρεία γκάμα προπτυχιακών και μεταπτυχιακών σπουδών,
                    σχεδιασμένων για να σας προετοιμάσουν για έναν συνεχώς εξελισσόμενο κόσμο.
                </p>
            </div>

            <div class="programs-grid">
                
                <article class="program-card">
                    <div class="program-tag">Προπτυχιακό</div>
                    <h3>Σχολή Πληροφορικής</h3>
                    <p>
                        Εστιάστε στην ανάπτυξη λογισμικού, την ανάλυση δεδομένων και την τεχνητή νοημοσύνη,
                        με πρόσβαση σε σύγχρονα εργαστήρια και ερευνητικά έργα.
                    </p>
                    <ul class="program-meta">
                        <li>Πτυχίο 4 ετών</li>
                        <li>Συνεργασίες με εταιρείες</li>
                    </ul>
                    <a href="#" class="program-link">Μάθετε περισσότερα →</a>
                </article>

                <article class="program-card">
                    <div class="program-tag">Προπτυχιακό</div>
                    <h3>Σχολή Διοίκησης & Οικονομίας</h3>
                    <p>
                        Αναπτύξτε δεξιότητες στη διοίκηση, τα χρηματοοικονομικά και το μάρκετινγκ
                        μέσα από μελέτες περιπτώσεων και πραγματικά έργα.
                    </p>
                    <ul class="program-meta">
                        <li>Δυνατότητα πρακτικής άσκησης</li>
                        <li>Καθοδήγηση επαγγελματικής σταδιοδρομίας</li>
                    </ul>
                    <a href="#" class="program-link">Μάθετε περισσότερα →</a>
                </article>

                <article class="program-card">
                    <div class="program-tag">Μεταπτυχιακό</div>
                    <h3>Σχολή Μηχανικών</h3>
                    <p>
                        Εξειδικευμένα μεταπτυχιακά που συνδυάζουν θεωρία και πράξη
                        σε τομείς όπως πολιτικοί, ηλεκτρολόγοι και μηχανολόγοι μηχανικοί.
                    </p>
                    <ul class="program-meta">
                        <li>Ερευνητικός προσανατολισμός</li>
                        <li>Σύγχρονες εγκαταστάσεις</li>
                    </ul>
                    <a href="#" class="program-link">Μάθετε περισσότερα →</a>
                </article>

            </div>
        </div>
    </section>

        <!-- CONTACT SECTION -->
    <section class="contact">
        <div class="contact-inner">
            <div class="contact-left">
                <h2>Επικοινωνία</h2>

                <div class="contact-info-item">
                    <span class="contact-label">Τηλέφωνο Γραμματείας</span>
                    <span class="contact-value">+30 210 123 4567</span>
                </div>

                <div class="contact-info-item">
                    <span class="contact-label">Email Γραμματείας</span>
                    <span class="contact-value">secretariat@university.gr</span>
                </div>

                <div class="contact-info-item">
                    <span class="contact-label">Ώρες Επικοινωνίας</span>
                    <span class="contact-value">Δευτέρα – Παρασκευή, 09:00 – 17:00</span>
                </div>
            </div>

            <div class="contact-right">
                <h3>Πού θα μας βρείτε</h3>
                <p class="contact-address">Σώρου 74 - Μαρούσι, Αθήνα</p>
                <div id="map" class="contact-map"></div>
            </div>
        </div>
    </section>


</main>

    <!-- FOOTER -->
    <?php include '../../includes/components/footer.php'; ?>

<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
    <script src="../assets/js/map.js"></script>

</body>

</html>
