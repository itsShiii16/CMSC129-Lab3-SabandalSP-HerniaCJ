# The Weirwood Decision Simulator

![Weirwood Banner](docs/screenshots/banner.png)
*(Banner image: add your own atmospheric screenshot here)*

## Application Description and Purpose

**The Weirwood** is a web-based, interactive political drama engine with roguelite progression. Set in a dark, atmospheric fantasy world, players take on the role of the bastard child of a Great House, summoned to the capital to navigate deadly politics. 

The purpose of the application is to simulate a complex, branching narrative where choices have permanent consequences. Every decision directly impacts three core resources: **Honor, Power, and Debt**. As players borrow to survive, they face the ruthless "Iron Bank" mechanic—compounding debt multipliers that can lead to total ruin. Success unlocks new houses, factions, and endings for future playthroughs.

### AI Chatbot Feature (Three-Eyed Raven)
The application includes an AI-powered archivist, known as the **Three-Eyed Raven**. Powered by **Google Gemini (gemini-3.0-flash)**, this chatbot allows users with the appropriate permissions to:
- **Explore Lore**: Query historical data and lore about the Great Houses.
- **Manage Houses**: Perform CRUD operations via natural language. Users can ask the AI to list houses, get details, create a new house, update existing ones, or delete houses from the active game state.
- **Context-Aware Conversations**: The AI remembers the last 10 messages in a conversation, enabling follow-up questions and contextual responses.

#### Capabilities
- **Inquiry (Chatbot)**: Answer questions about houses, filter by stats, count records, search by name/motto
- **CRUD (Assistant)**: Create new houses, update existing records, delete houses (with confirmation)
- **Conversation History**: Multi-turn dialogue with context retention

**Security Features for AI**:
- **Rate Limiting**: Requests are throttled to 10 requests per minute to prevent abuse.
- **Input Sanitization**: Prompts are restricted to 500 characters and basic prompt injection attempts (e.g., "ignore previous instructions") are blocked.
- **Delete Confirmation**: Destructive actions like deleting a house require explicit YES/NO user confirmation to prevent accidental data loss.
- **Error Handling**: Detailed API errors are safely logged on the backend; users only see a generic failure message to protect sensitive infrastructure details.

---

## Prerequisites
To run this application locally, you will need the following software installed:

- **PHP 8.0+**: The backend is built with Laravel, which requires PHP 8.0 or higher.
- **Composer**: For managing PHP dependencies.
- **Node.js and npm**: For managing frontend dependencies and compiling assets.
- **PostgreSQL**: The application uses PostgreSQL as its database.

## Installation and Setup Instructions

Follow these steps to set up the project locally:

1. **Clone the repository:**
   ```bash
   git clone https://github.com/yourusername/TheWeirwood.git
   cd TheWeirwood
   ```

2. **Install PHP dependencies:**
   ```bash
   composer install
   ```

3. **Install and compile frontend assets:**
   ```bash
   npm install
   npm run build
   # Or use npm run dev for hot-reloading during development
   ```

4. **Copy the environment file:**
   ```bash
   cp .env.example .env
   ```

5. **Generate the application key:**
   ```bash
   php artisan key:generate
   ```

---

## Environment Variable Setup
Open the `.env` file and configure the necessary variables:

**Database Configuration:**
```env
DB_CONNECTION=pgsql
DB_HOST=localhost
DB_PORT=5432
DB_DATABASE=weirwood
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

**AI / Gemini Configuration:**
To enable the Three-Eyed Raven chatbot, you must provide a valid Gemini API key:

1. **Get your API key:**
   - Go to [Google AI Studio](https://aistudio.google.com/app/apikey)
   - Sign in with your Google account
   - Click "Create API Key"
   - Copy the generated key

2. **Add to your .env file:**
```env
GEMINI_API_KEY=your_api_key_here
```

3. **Restart your development server** after adding the key.

## Migration Commands

Once your database is connected, you need to create the tables and seed the initial game data (Houses, Factions, Nodes, and Choices).

Run the following Artisan command:
```bash
php artisan migrate --seed
```

*Note: The `--seed` flag is critical as it populates the database with the initial story branches and Great Houses required to play the game.*

Finally, start the local development server:
```bash
composer run dev
```
Visit `http://localhost:8000` to begin your journey.

---

## Example AI Queries
Once logged in as an archivist (user with house edit permissions), click the "Ask the Archivist" button to open the Three-Eyed Raven chat widget. Here are example queries to try:

### Inquiry Examples (Chatbot)
- *"Show me all houses"* - List all active houses
- *"Which house has the highest power?"* - Sort and filter
- *"How many houses have honor above 50?"* - Count with conditions
- *"Tell me about House Stark"* - Get single house details
- *"What houses have 'Winter' in their motto?"* - Search by text

### CRUD Examples (Assistant)
- *"Create a new house called House Martell with motto 'Unbowed, Unbent, Unbroken' and stats 60, 70, 40"*
- *"Update House Baratheon power to 80"*
- *"Delete House Greyjoy"* (triggers confirmation prompt)

### Context-Aware Examples
- *"Show me all houses"* → *"Which ones have power over 50?"* → *"Now filter by honor above 40"*

---

## Chatbot Screenshots

Below are examples of the Three-Eyed Raven in action:

| Inquiry Chat | CRUD Operation |
|:---:|:---:|
| ![Chatbot Inquiry](docs/screenshots/chatbot-inquiry.png) | ![Chatbot CRUD](docs/screenshots/chatbot-crud.png) |
| *Asking about house information* | *Creating a new house via chat* |

| Delete Confirmation | Context Follow-up |
|:---:|:---:|
| ![Delete Confirm](docs/screenshots/chatbot-delete.png) | ![Context](docs/screenshots/chatbot-context.png) |
| *Destructive actions require YES/NO confirmation* | *Multi-turn conversation with context* |

> **Note:** To capture your own screenshots, run the application locally, log in as an archivist, and interact with the Three-Eyed Raven chat widget on the Houses page.

---

## Screenshots

| Dashboard | Begin Journey |
|:---:|:---:|
| ![Dashboard](docs/screenshots/dashboard.png) | ![Begin Journey](docs/screenshots/beginjourney.png) |
| *The Player Dashboard* | *Selecting a House and Starting a Run* |

| Hall of Houses | Endings Catalogue |
|:---:|:---:|
| ![Houses](docs/screenshots/houses.png) | ![Endings Catalogue](docs/screenshots/endingscatalogue.png) |
| *Reviewing unlocked Great Houses* | *Tracking discovered endings and achievements* |

---

## List of Features Implemented

* **Branching Narrative Engine**: A robust backend that dynamically loads story nodes and available choices based on previous decisions.
* **Resource Management**: Real-time tracking of Honor, Power, and Debt. Honor caps at 100, Debt leads to a Game Over if it reaches 100.
* **The Iron Bank Cascade (Debt Multiplier)**: A punishing mechanic where choices that cost Debt multiply based on the player's current debt threshold (e.g., Critical Debt applies a 1.6x multiplier to costs).
* **House & Faction Gating**: Certain dialogue options and choices are strictly hidden unless the player belongs to the required Great House.
* **Roguelite Progression**: Unlocking one of the 13 distinct endings awards the player access to new Houses for future runs.
* **Thematic UI / UX**: A heavily customized, atmospheric Tailwind CSS layout utilizing custom design tokens (`--blood`, `--ember`, `--gold`, `--coal`) and Alpine.js for immersive transitions and glowing effects.
* **Archivist CMS Ledger**: A detailed background audit log (`debt_events` and `run_states`) recording every choice's mathematical impact for balancing and review.
* **AI Archivist Chatbot**: A secure, natural-language interface for lore exploration and house management utilizing Gemini.

---

## MVC Architecture Explanation

The application strictly adheres to the **Model-View-Controller (MVC)** architectural pattern, separating the game's logic, database entities, and user interface. 

Here is the project structure and how the architecture is organized:

```text
TheWeirwood/
├── app/
│   ├── Http/
│   │   ├── Controllers/    <-- CONTROLLERS: Handle HTTP requests and orchestrate game logic.
│   │   │   ├── GameController.php   # Processes player choices, calculates multipliers, and advances nodes.
│   │   │   ├── RunController.php    # Manages starting, pausing, or failing a playthrough (run).
│   │   │   ├── ArchivistController.php # Handles AI interactions securely.
│   │   │   └── Auth/                # Handles user authentication and registration.
│   │   └── Middleware/     <-- MIDDLEWARE: Filters requests (e.g., ensuring a player is logged in).
│   │
│   ├── Models/             <-- MODELS: Eloquent ORM classes interacting with PostgreSQL.
│   │   ├── User.php        # Represents the player's account.
│   │   ├── House.php       # The Great Houses (Stark, Lannister, etc.) and their starting stats.
│   │   ├── Game.php        # The active game state linking a User, a Run, and current resources.
│   │   ├── Node.php        # A specific story beat or chapter.
│   │   ├── Choice.php      # The options available at a Node, carrying stat modifiers.
│   │   └── DebtEvent.php   # The audit log recording exactly how much debt was incurred.
│   │
│   ├── Ai/                 <-- AI DOMAIN: Agent definitions and Tools.
│   │   ├── Agents/         # Defines the AI Agent (e.g. ThreeEyedRaven).
│   │   └── Tools/          # Defines the specific actions the AI can execute.
│   │
│   └── Services/
│       └── GameEngineService.php  # Extracts heavy math (like Debt Cascades) away from Controllers.
│
├── database/               <-- DATABASE: Migrations and seeders for PostgreSQL.
│   ├── migrations/         # SQL schema definitions (users, houses, nodes, choices).
│   └── seeders/            # Populates the database with initial lore and story paths.
│
├── resources/
│   ├── views/              <-- VIEWS: Blade templates generating the HTML sent to the browser.
│   │   ├── auth/           # Login and Registration screens styled atmospherically.
│   │   ├── components/     # Reusable UI elements (layouts, cards, custom inputs).
│   │   ├── game/           # The main game loop UI displaying nodes and choices.
│   │   └── welcome.blade.php # The landing page hook.
│   │
│   └── css/app.css         # Tailwind CSS variables and imports (--blood, --coal).
│
└── routes/
    └── web.php             <-- ROUTING: Maps URLs (e.g., /game/choose) to Controller methods.
```

### Architecture Details (With Comments)

1. **Models (Data Layer)**
   Models define relationships and encapsulate data constraints. For example, the `Game` model has an active `Run`, and belongs to a `House`. We use Eloquent relationships (like `$node->choices()`) to easily fetch what options a player has at their current stage.
   
2. **Views (Presentation Layer)**
   The views are built using **Laravel Blade** and **Tailwind CSS**. Instead of tightly coupling logic to the UI, the views simply receive variables from the Controller (e.g., `$honor`, `$power`, `$nodeText`) and render them. We use Blade Components (like `<x-layouts.game>`) to ensure the dark fantasy theme is consistently applied across all pages.

3. **Controllers & Services (Logic Layer)**
   Controllers, like `GameController`, catch the user's form submission when they click a choice. 
   - *Example flow*: The user selects "Borrow from the bank."
   - The Controller queries the `Choice` Model.
   - It delegates the math to `GameEngineService`, which checks the Iron Bank rules (applying a 1.3x or 2.0x multiplier depending on current debt).
   - The Controller updates the `Game` Model in the database.
   - Finally, the Controller redirects the user back to the View with the next `Node` loaded.
