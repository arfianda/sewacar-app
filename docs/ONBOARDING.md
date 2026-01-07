# Team Onboarding Checklist

## 🎯 ONBOARDING GUIDE FOR NEW TEAM MEMBERS

Selamat datang di Sewacar Team! Panduan ini akan membantu Anda memulai dalam 1 hari kerja.

---

## 📅 DAY 1: SETUP & ORIENTATION

### Morning (1-2 hours)

#### ☐ 1. Environment Check

- [ ] PHP 7.4+ installed: `php --version`
- [ ] MySQL/MariaDB installed: `mysql --version`
- [ ] Apache installed: `apache2 -v` (Linux) or Services panel (Windows)
- [ ] Apache mod_rewrite enabled
- [ ] Editor/IDE installed (VSCode, PHPStorm, Sublime)

#### ☐ 2. Read Documentation

- [ ] **Read:** [QUICKSTART.md](QUICKSTART.md) (15 min)
- [ ] **Scan:** [INDEX.md](INDEX.md) for overview (5 min)
- [ ] **Keep open:** [QUICK_REFERENCE.md](QUICK_REFERENCE.md) while coding

#### ☐ 3. Setup Application

```bash
# 1. Clone/download repository
cd c:\Users\Arfianda\OneDrive\Documents\webproject\sewacar

# 2. Import database
mysql -u root -p sewacar_app < database/sewacar_app.sql

# 3. Edit Database.php
# app/config/Database.php
# Update: $host, $db, $user, $password

# 4. Restart services
sudo service apache2 restart
sudo service mysql restart

# 5. Test access
# http://localhost/sewacar/login
```

#### ☐ 4. First Login

- [ ] Login as Admin: `admin@sewacar.com` / `password123`
- [ ] Explore Admin Dashboard
- [ ] Check Users List
- [ ] Check Cars List
- [ ] Logout & login as User: `user@sewacar.com` / `password123`
- [ ] Explore User Dashboard
- [ ] Test browse cars & filtering
- [ ] Logout

**Morning Checkpoint:** ✅ All basic functionality tested

---

### Afternoon (2-3 hours)

#### ☐ 5. Explore Codebase

```bash
# Open in IDE
cd sewacar/

# Understand structure
app/
  ├── config/          ← Router, Database, Autoloader
  ├── controllers/     ← Business logic
  ├── models/          ← Data access
  ├── middlewares/     ← Access control
  ├── views/           ← HTML templates
  └── helpers.php      ← Utility functions
public/
  ├── index.php        ← Entry point
  └── .htaccess        ← URL rewriting
database/
  └── sewacar_app.sql    ← Schema & demo data
```

#### ☐ 6. Understanding MVC

- [ ] **Read:** [DOCUMENTATION.md](DOCUMENTATION.md) - Architecture section (30 min)
- [ ] **Review:** How a request flows:
  1. User clicks link
  2. Apache .htaccess redirects to index.php
  3. Router matches URL pattern
  4. Controller method called
  5. Model queries database
  6. View renders HTML
  7. Response sent to browser

#### ☐ 7. Study Key Files

- [ ] [public/index.php](public/index.php) - Route definitions (19 routes)
- [ ] [app/config/Router.php](app/config/Router.php) - Routing logic
- [ ] [app/models/User.php](app/models/User.php) - User CRUD
- [ ] [app/models/Car.php](app/models/Car.php) - Car CRUD
- [ ] [app/controllers/AdminController.php](app/controllers/AdminController.php) - Admin logic
- [ ] [app/views/admin/users.php](app/views/admin/users.php) - Example view

#### ☐ 8. Test CRUD Operations

- [ ] Add new user via registration
- [ ] Add new car via admin panel
- [ ] Edit car details
- [ ] Try search functionality
- [ ] Try pagination
- [ ] Delete car
- [ ] Check database changes

**Afternoon Checkpoint:** ✅ Code structure understood

---

## 📚 WEEK 1: DEEP DIVE

### ☐ Monday: Routes & Controllers

#### Morning

- [ ] **Read:** [API.md](API.md) - All 19 routes (30 min)
- [ ] **Study:** URL patterns:
  - `/login` → LoginController::login()
  - `/admin/users` → AdminController::users()
  - `/admin/cars/{id}` → AdminController::carDetail($id)
  - `/user/browse-cars` → UserController::browseCars()

#### Afternoon

- [ ] **Trace:** One complete request flow
  1. Click user management link
  2. Trace through .htaccess
  3. Trace through Router
  4. Trace through AdminController::users()
  5. Trace through User model
  6. Trace through view rendering

#### Exercise

- [ ] **Create** a simple test controller
- [ ] **Add** a test route
- [ ] **Verify** it works

---

### ☐ Tuesday: Database & Models

#### Morning

- [ ] **Review:** [TECH_STACK.md](TECH_STACK.md) - Database schema (20 min)
- [ ] **Study:** Users table structure
- [ ] **Study:** Cars table structure
- [ ] **Login to MySQL:**
  ```bash
  mysql -u root -p
  USE sewacar_app;
  SHOW TABLES;
  DESCRIBE users;
  DESCRIBE cars;
  ```

#### Afternoon

- [ ] **Read:** [app/models/User.php](app/models/User.php) line by line
- [ ] **Understand:**
  - register() method
  - login() method
  - getAll() with pagination
  - countAll() for total count
- [ ] **Test:** Direct model calls

  ```php
  require 'app/config/Autoloader.php';
  require 'app/config/Database.php';

  $user = new App\Models\User();
  $users = $user->getAll(1, 10);
  var_dump($users);
  ```

#### Exercise

- [ ] **Write** a database query manually
- [ ] **Use** prepared statements
- [ ] **Verify** results in database

---

### ☐ Wednesday: Views & Frontend

#### Morning

- [ ] **Review:** Original HTML files still intact
  - [index.html](index.html) - Still available
  - [assets/css/style.css](assets/css/style.css) - Not modified
  - [assets/js/script.js](assets/js/script.js) - Not modified

#### Afternoon

- [ ] **Study:** View files

  - [app/views/admin/users.php](app/views/admin/users.php) - Pagination example
  - [app/views/admin/cars.php](app/views/admin/cars.php) - Filtering example
  - [app/views/user/browse-cars.php](app/views/user/browse-cars.php) - Search example

- [ ] **Understand:**
  - How data is passed to views
  - How to loop through data
  - How to create pagination links
  - How to preserve filter parameters

#### Exercise

- [ ] **Create** a simple view template
- [ ] **Add** data display
- [ ] **Test** in controller

---

### ☐ Thursday: Security & Best Practices

#### Morning

- [ ] **Read:** Security section in [DOCUMENTATION.md](DOCUMENTATION.md)
- [ ] **Understand:**
  - BCRYPT password hashing
  - Prepared statements (SQL injection prevention)
  - htmlspecialchars (XSS prevention)
  - Middleware for authorization
  - Input validation

#### Afternoon

- [ ] **Review:** [DEVELOPER_GUIDE.md](DEVELOPER_GUIDE.md) - Code patterns section
- [ ] **Study:** Examples of:
  - ✅ Correct database queries
  - ✅ Correct password handling
  - ✅ Correct input validation
  - ✅ Correct output encoding

#### Exercise

- [ ] **Write** a secure CRUD operation
- [ ] **Verify** no SQL injection possible
- [ ] **Verify** no XSS possible

---

### ☐ Friday: Help & Support

#### Morning

- [ ] **Review:** [TROUBLESHOOTING.md](TROUBLESHOOTING.md)
- [ ] **Understand:** Common issues & solutions
- [ ] **Learn:** Debugging techniques
- [ ] **Check:** Logs & error messages

#### Afternoon

- [ ] **Practice:** Debugging a problem
  1. Read error message carefully
  2. Enable debug mode
  3. Use dd() helper to inspect data
  4. Check logs
  5. Trace code flow

#### Exercise

- [ ] **Solve** a deliberately introduced bug
- [ ] **Document** your debugging steps
- [ ] **Discuss** with team

**Week 1 Checkpoint:** ✅ You can understand & modify code

---

## 💻 WEEK 2: HANDS-ON DEVELOPMENT

### ☐ Monday-Tuesday: Small Task

- [ ] Pick a small feature
- [ ] Implement following MVC pattern
- [ ] Test thoroughly
- [ ] Get code review

### ☐ Wednesday-Thursday: Medium Task

- [ ] Pick a medium feature
- [ ] Complete implementation
- [ ] Write tests
- [ ] Documentation

### ☐ Friday: Reflection & Planning

- [ ] Review what you learned
- [ ] Plan next steps
- [ ] Identify knowledge gaps
- [ ] Set personal learning goals

---

## 🎓 ESSENTIAL KNOWLEDGE

### Must Know

- [ ] How MVC works
- [ ] How routing works
- [ ] How database models work
- [ ] How views receive data
- [ ] How authentication works
- [ ] How pagination works
- [ ] How filtering works

### Should Know

- [ ] PSR-4 namespaces
- [ ] Prepared statements
- [ ] Session management
- [ ] Password hashing
- [ ] HTTP methods (GET/POST)
- [ ] Query strings & parameters

### Nice to Know

- [ ] Apache .htaccess
- [ ] URL rewriting
- [ ] PDO drivers
- [ ] Database indexes
- [ ] BCRYPT algorithm
- [ ] Common design patterns

---

## 📖 DOCUMENTATION TO READ

### Priority Order

#### Week 1

1. **[QUICKSTART.md](QUICKSTART.md)** - 15 min
2. **[INDEX.md](INDEX.md)** - 10 min
3. **[DOCUMENTATION.md](DOCUMENTATION.md)** - 90 min
4. **[API.md](API.md)** - 30 min
5. **[QUICK_REFERENCE.md](QUICK_REFERENCE.md)** - Keep open while coding

#### Week 2+

6. **[DEVELOPER_GUIDE.md](DEVELOPER_GUIDE.md)** - Before writing code
7. **[TECH_STACK.md](TECH_STACK.md)** - Architecture decisions
8. **[TROUBLESHOOTING.md](TROUBLESHOOTING.md)** - When you have issues

---

## ✅ SKILLS CHECKLIST

### By End of Week 1, You Should:

#### Understanding

- [ ] Understand MVC architecture completely
- [ ] Understand request/response flow
- [ ] Understand database schema
- [ ] Understand routing system
- [ ] Understand authentication system

#### Practical Skills

- [ ] Can read & understand any file
- [ ] Can trace code execution
- [ ] Can use debugging tools
- [ ] Can read error messages
- [ ] Can check database directly

#### Security Awareness

- [ ] Know about SQL injection
- [ ] Know about XSS attacks
- [ ] Know about password security
- [ ] Know about session security
- [ ] Know about authentication

---

## 🚀 YOUR FIRST TASK

### Assignment: Add a New Admin Function

#### Requirement

Add ability for admin to view car rental statistics:

- Total cars in inventory
- Total cars available
- Total cars rented
- Total cars in maintenance
- Average price per day

#### Steps

1. **Create Model Method** (Car.php)
   - Add getStatistics() method
2. **Create Controller Method** (AdminController.php)
   - Add statistics() method
   - Call model & prepare data
3. **Create View** (app/views/admin/statistics.php)
   - Display statistics cards
   - Use existing CSS styling
4. **Add Route** (public/index.php)
   - Add route: `/admin/statistics`
5. **Test**
   - Access /admin/statistics
   - Verify data displays correctly
6. **Get Code Review**
   - Follow security practices
   - Follow code patterns
   - Proper error handling

#### Resources

- Reference: [DEVELOPER_GUIDE.md](DEVELOPER_GUIDE.md) - Adding New Features
- Reference: [API.md](API.md) - Existing routes pattern
- Code Review: [QUICK_REFERENCE.md](QUICK_REFERENCE.md) - Code snippets

**Estimated Time:** 2-3 hours

---

## 🆘 GETTING HELP

### When You're Stuck

1. **Check Documentation First**

   - [QUICK_REFERENCE.md](QUICK_REFERENCE.md) for quick lookup
   - [TROUBLESHOOTING.md](TROUBLESHOOTING.md) for problems
   - [API.md](API.md) for endpoint info

2. **Debug Your Code**

   - Enable debug mode
   - Use dd() helper
   - Check logs
   - Trace code execution

3. **Ask Questions**
   - Senior developer on team
   - Code review process
   - Team meetings
   - Slack/Discord

### Common Issues & Solutions

| Issue               | Solution                                     |
| ------------------- | -------------------------------------------- |
| 404 Error           | Check .htaccess, routes, mod_rewrite enabled |
| Database error      | Check Database.php config, MySQL running     |
| Session not working | Check storage/ folder writable               |
| Can't login         | Check bcrypt hash, verify user exists        |
| View not displaying | Check variable passed, check view path       |

---

## 📋 ONBOARDING COMPLETION CHECKLIST

### By End of Week 1

- [ ] Environment setup complete
- [ ] Application running locally
- [ ] All features tested
- [ ] Project structure understood
- [ ] Code patterns recognized
- [ ] Security practices known
- [ ] Can trace request flow
- [ ] Can read any file
- [ ] Can debug problems
- [ ] Documentation reviewed

### By End of Week 2

- [ ] First task completed
- [ ] Code review done
- [ ] Can implement features
- [ ] Comfortable with codebase
- [ ] Know where to find help
- [ ] Can solve problems independently
- [ ] Ready to contribute

---

## 📞 TEAM CONTACTS

**Senior Developer:** [Name/Contact]  
**Tech Lead:** [Name/Contact]  
**Project Manager:** [Name/Contact]

**Quick Questions:** [Slack/Discord/Email]  
**Code Review:** Pull request on [Repository]

---

## 🎉 SUCCESS CRITERIA

You're ready to work independently when:

✅ You can setup the project from scratch  
✅ You understand the MVC architecture  
✅ You can read & understand any file  
✅ You can modify existing code  
✅ You can implement new features  
✅ You can debug problems  
✅ You follow security practices  
✅ You write clean code  
✅ You get positive code reviews

---

## 📝 NOTES FOR YOU

**Your Learning Style:**

- [ ] Visual learner? Read diagrams in TECH_STACK.md
- [ ] Hands-on learner? Start with practical tasks
- [ ] Reader? Read DOCUMENTATION.md thoroughly
- [ ] Question asker? Schedule 1-on-1 with senior dev

**Your Pace:**

- [ ] Fast: Complete in 3-4 days, move to complex tasks
- [ ] Normal: Follow week-by-week plan
- [ ] Slow: Take extra time on each section, no rush

**Your Goals:**

- [ ] Backend specialist: Focus on models & controllers
- [ ] Full-stack: Study everything equally
- [ ] DevOps: Focus on deployment & operations
- [ ] Security: Deep dive into security sections

---

**Welcome to the Sewacar Team! 🚀**

You're on track to become a valuable contributor.  
Don't hesitate to ask questions - we're here to help!

---

_Last Updated: 2026-01-06_  
_Onboarding Version: 1.0_  
_Estimated Duration: 1-2 weeks_
