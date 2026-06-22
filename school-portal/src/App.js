import { useState } from "react";

// ── CLASS 9 TECHNICAL ──
// ── CLASS 10 TECHNICAL ──
// ── CLASS 11 TECHNICAL ──
// ── CLASS 12 TECHNICAL ──
const TEACHERS = [
  // CLASS 9 — TECHNICAL
  { id: 1,  name: "Yubraj Nepal",        email: "yubraj9@gmail.com",      password: "yubraj@9",       subjects: ["Mathematics"],                              class: "9",  stream: "technical", avatar: "YN" },
  { id: 2,  name: "Santosh Thakur",      email: "santosh9@gmail.com",     password: "santosh@9",      subjects: ["English"],                                  class: "9",  stream: "technical", avatar: "ST" },
  { id: 3,  name: "Shiva Pranav Regmi",  email: "shiva9@gmail.com",       password: "shiva@9",        subjects: ["Nepali"],                                   class: "9",  stream: "technical", avatar: "SP" },
  { id: 4,  name: "Deepak Bhattarai",    email: "deepak9@gmail.com",      password: "deepak@9",       subjects: ["Science"],                                  class: "9",  stream: "technical", avatar: "DB" },
  { id: 5,  name: "Kulraj Poudel",       email: "kulraj9@gmail.com",      password: "kulraj@9",       subjects: ["Optional Mathematics"],                     class: "9",  stream: "technical", avatar: "KP" },
  { id: 6,  name: "Laxman Pandey",       email: "laxman9@gmail.com",      password: "laxman@9",       subjects: ["C Programming"],                            class: "9",  stream: "technical", avatar: "LP" },
  { id: 7,  name: "Aniel Gurung",        email: "aniel9@gmail.com",       password: "aniel@9",        subjects: ["Electro-System"],                           class: "9",  stream: "technical", avatar: "AG" },
  { id: 8,  name: "Sanjay Chettri",      email: "sanjay9@gmail.com",      password: "sanjay@9",       subjects: ["Computer Fundamentals & Applications"],     class: "9",  stream: "technical", avatar: "SC" },
  { id: 9,  name: "Prakash Pokhrel",     email: "prakash9@gmail.com",     password: "prakash@9",      subjects: ["Website Design"],                           class: "9",  stream: "technical", avatar: "PP" },

  // CLASS 10 — TECHNICAL
  { id: 10, name: "Aniel Gurung",        email: "aniel10@gmail.com",      password: "aniel@10",       subjects: ["Mathematics"],                              class: "10", stream: "technical", avatar: "AG" },
  { id: 11, name: "Santosh Thakur",      email: "santosh10@gmail.com",    password: "santosh@10",     subjects: ["English"],                                  class: "10", stream: "technical", avatar: "ST" },
  { id: 12, name: "Shiva Dhakal",        email: "shiva10@gmail.com",      password: "shiva@10",       subjects: ["Nepali"],                                   class: "10", stream: "technical", avatar: "SD" },
  { id: 13, name: "Manoj Gajurel",       email: "manoj10@gmail.com",      password: "manoj@10",       subjects: ["Optional Mathematics"],                     class: "10", stream: "technical", avatar: "MG" },
  { id: 14, name: "Yogendra Acharya",    email: "yogendra10@gmail.com",   password: "yogendra@10",    subjects: ["Science"],                                  class: "10", stream: "technical", avatar: "YA" },
  { id: 15, name: "Laxman Pandey",       email: "laxman10@gmail.com",     password: "laxman@10",      subjects: ["C++"],                                      class: "10", stream: "technical", avatar: "LP" },
  { id: 16, name: "Prakash Pokhrel",     email: "prakash10@gmail.com",    password: "prakash@10",     subjects: ["Database Management System (DBMS)"],        class: "10", stream: "technical", avatar: "PP" },
  { id: 17, name: "Aniel Tech",          email: "anieltech10@gmail.com",  password: "anieltech@10",   subjects: ["Electronics Repair & Maintenance"],         class: "10", stream: "technical", avatar: "AT" },
  { id: 18, name: "Sanjay Chettri",      email: "sanjay10@gmail.com",     password: "sanjay@10",      subjects: ["Computer Hardware"],                        class: "10", stream: "technical", avatar: "SC" },

  // CLASS 11 — TECHNICAL
  { id: 19, name: "Tika Dahal",          email: "tika11java@gmail.com",   password: "tika@11java",    subjects: ["Programming in Java"],                      class: "11", stream: "technical", avatar: "TD" },
  { id: 20, name: "Tika Dahal",          email: "tika11os@gmail.com",     password: "tika@11os",      subjects: ["Operating System"],                         class: "11", stream: "technical", avatar: "TD" },
  { id: 21, name: "Santosh Thakur",      email: "santosh11@gmail.com",    password: "santosh@11",     subjects: ["English"],                                  class: "11", stream: "technical", avatar: "ST" },
  { id: 22, name: "Shiva Dhakal",        email: "shiva11@gmail.com",      password: "shiva@11",       subjects: ["Nepali"],                                   class: "11", stream: "technical", avatar: "SD" },
  { id: 23, name: "Deepak Bhattarai",    email: "deepak11@gmail.com",     password: "deepak@11",      subjects: ["Chemistry"],                                class: "11", stream: "technical", avatar: "DB" },
  { id: 24, name: "Yogendra Acharya",    email: "yogendra11@gmail.com",   password: "yogendra@11",    subjects: ["Physics"],                                  class: "11", stream: "technical", avatar: "YA" },
  { id: 25, name: "Sumit Shah",          email: "sumit11coa@gmail.com",   password: "sumit@11coa",    subjects: ["Computer Organization and Architecture"],   class: "11", stream: "technical", avatar: "SS" },
  { id: 26, name: "Yubraj Nepal",        email: "yubraj11@gmail.com",     password: "yubraj@11",      subjects: ["Mathematics"],                              class: "11", stream: "technical", avatar: "YN" },
  { id: 27, name: "Sumit Shah",          email: "sumit11web@gmail.com",   password: "sumit@11web",    subjects: ["Web and Mobile Application Development"],   class: "11", stream: "technical", avatar: "SS" },

  // CLASS 12 — TECHNICAL
  { id: 28, name: "Tika Dahal",          email: "tika12@gmail.com",       password: "tika@12",        subjects: ["Visual Programming"],                       class: "12", stream: "technical", avatar: "TD" },
  { id: 29, name: "Prakash Pokhrel",     email: "prakash12@gmail.com",    password: "prakash@12",     subjects: ["Computer Network"],                         class: "12", stream: "technical", avatar: "PP" },
  { id: 30, name: "Sumit Shah",          email: "sumit12ct@gmail.com",    password: "sumit@12ct",     subjects: ["Contemporary Technology"],                  class: "12", stream: "technical", avatar: "SS" },
  { id: 31, name: "Aniel Gurung",        email: "aniel12@gmail.com",      password: "aniel@12",       subjects: ["Software Engineering and Project"],         class: "12", stream: "technical", avatar: "AG" },
  { id: 32, name: "Santosh Thakur",      email: "santosh12@gmail.com",    password: "santosh@12",     subjects: ["English"],                                  class: "12", stream: "technical", avatar: "ST" },
  { id: 33, name: "Bimala Mishra",       email: "bimala12@gmail.com",     password: "bimala@12",      subjects: ["Social"],                                   class: "12", stream: "technical", avatar: "BM" },
  { id: 34, name: "Yogendra Acharya",    email: "yogendra12math@gmail.com", password: "yogendra@12math", subjects: ["Mathematics"],                          class: "12", stream: "technical", avatar: "YA" },
  { id: 35, name: "Deepak Bhattarai",    email: "deepak12@gmail.com",     password: "deepak@12",      subjects: ["Chemistry"],                                class: "12", stream: "technical", avatar: "DB" },
  { id: 36, name: "Yogendra Acharya",    email: "yogendra12phy@gmail.com", password: "yogendra@12phy", subjects: ["Physics"],                                class: "12", stream: "technical", avatar: "YA" },
];

const STUDENTS = [
  // CLASS 9 — TECHNICAL
  { id: 1,  name: "Aasadnya Karsol",      class: "9 Technical" },
  { id: 2,  name: "Achyut Parajuli",      class: "9 Technical" },
  { id: 3,  name: "Agrosh Dahal",         class: "9 Technical" },
  { id: 4,  name: "Alina Ala Magar",      class: "9 Technical" },
  { id: 5,  name: "Anrit Karki",          class: "9 Technical" },
  { id: 6,  name: "Anubhav Bhattarai",    class: "9 Technical" },
  { id: 7,  name: "Anushra Nepal",        class: "9 Technical" },
  { id: 8,  name: "Apekshya Dongi",       class: "9 Technical" },
  { id: 9,  name: "Basanta Ghimire",      class: "9 Technical" },
  { id: 10, name: "Bidhou Dimal Bairagi", class: "9 Technical" },
  { id: 11, name: "Dawa Tamang",          class: "9 Technical" },
  { id: 12, name: "Diwos Ojha",           class: "9 Technical" },
  { id: 13, name: "Diwashish Dhungel",    class: "9 Technical" },
  { id: 14, name: "Gumsen Solung",        class: "9 Technical" },
  { id: 15, name: "Himal Shrestha",       class: "9 Technical" },
  { id: 16, name: "Ishika Kunwar",        class: "9 Technical" },
  { id: 17, name: "Jenish Ghimire",       class: "9 Technical" },
  { id: 18, name: "Kabij Karki",          class: "9 Technical" },
  { id: 19, name: "Krishant Adhikari",    class: "9 Technical" },
  { id: 20, name: "Namrata Oisha",        class: "9 Technical" },
  { id: 21, name: "Prabesh Dhaval",       class: "9 Technical" },
  { id: 22, name: "Prabesh Kafle",        class: "9 Technical" },
  { id: 23, name: "Pramoda Khatri",       class: "9 Technical" },
  { id: 24, name: "Prativa Poudyal",      class: "9 Technical" },
  { id: 25, name: "Pritam Babu Niroula",  class: "9 Technical" },
  { id: 26, name: "Priyanchan Rai",       class: "9 Technical" },
  { id: 27, name: "Priyanka Pokrel",      class: "9 Technical" },
  { id: 28, name: "Ruksuya Mukhiya",      class: "9 Technical" },
  { id: 29, name: "Rojan Sundas",         class: "9 Technical" },
  { id: 30, name: "Sahisha Adhikari",     class: "9 Technical" },
  { id: 31, name: "Safal Khalo",          class: "9 Technical" },
  { id: 32, name: "Samir Kafle",          class: "9 Technical" },
  { id: 33, name: "Sayana Khati",         class: "9 Technical" },
  { id: 34, name: "Shisir Dulal",         class: "9 Technical" },
  { id: 35, name: "Simral Budhathoki",    class: "9 Technical" },
  { id: 36, name: "Siwani Regmi",         class: "9 Technical" },
  { id: 37, name: "Sohan Khanal",         class: "9 Technical" },
  { id: 38, name: "Suraj Koirala",        class: "9 Technical" },
  { id: 39, name: "Suraj Ojha",           class: "9 Technical" },
  { id: 40, name: "Susil Dahal",          class: "9 Technical" },
  { id: 41, name: "Tulasa Adhikari",      class: "9 Technical" },
  { id: 42, name: "Utsab Rijal",          class: "9 Technical" },
  { id: 43, name: "Yudin Ghimire",        class: "9 Technical" },
  { id: 44, name: "Yunush Pathan",        class: "9 Technical" },
  { id: 45, name: "Basanta Dulal",        class: "9 Technical" },

  // CLASS 10 — TECHNICAL
  { id: 46, name: "Aasha Pokhrel",        class: "10 Technical" },
  { id: 47, name: "Aayusha Bhungana",     class: "10 Technical" },
  { id: 48, name: "Abhisekh Lasot",       class: "10 Technical" },
  { id: 49, name: "Aditi Thapa",          class: "10 Technical" },
  { id: 50, name: "Admond Dhungel",       class: "10 Technical" },
  { id: 51, name: "Agram Rijal",          class: "10 Technical" },
  { id: 52, name: "Anil Thakur",          class: "10 Technical" },
  { id: 53, name: "Anish Chambagam",      class: "10 Technical" },
  { id: 54, name: "Ansal Tamang",         class: "10 Technical" },
  { id: 55, name: "Anjila Basnet",        class: "10 Technical" },
  { id: 56, name: "Aspit Dhimal",         class: "10 Technical" },
  { id: 57, name: "Bhuvan Gautam",        class: "10 Technical" },
  { id: 58, name: "Darpan Shrestha",      class: "10 Technical" },
  { id: 59, name: "Denny Tamang",         class: "10 Technical" },
  { id: 60, name: "Desire Nepal",         class: "10 Technical" },
  { id: 61, name: "Dibyaw Dahal",         class: "10 Technical" },
  { id: 62, name: "Dipal Niroula",        class: "10 Technical" },
  { id: 63, name: "Dipson Pokhrel",       class: "10 Technical" },
  { id: 64, name: "Diwas Khatiwada",      class: "10 Technical" },
  { id: 65, name: "Gauraw Pokhrel",       class: "10 Technical" },
  { id: 66, name: "Geema Katwal",         class: "10 Technical" },
  { id: 67, name: "Gopal Dhakal",         class: "10 Technical" },
  { id: 68, name: "Jesika Limbu",         class: "10 Technical" },
  { id: 69, name: "Krisma Adhikari",      class: "10 Technical" },
  { id: 70, name: "Manisha Upreti",       class: "10 Technical" },
  { id: 71, name: "Manjil Parajuli",      class: "10 Technical" },
  { id: 72, name: "Nelang Tamang",        class: "10 Technical" },
  { id: 73, name: "Nishant Bohora",       class: "10 Technical" },
  { id: 74, name: "Piyong Rai",           class: "10 Technical" },
  { id: 75, name: "Prajana Adhikari",     class: "10 Technical" },
  { id: 76, name: "Pramila Basnet",       class: "10 Technical" },
  { id: 77, name: "Poma Bista",           class: "10 Technical" },
  { id: 78, name: "Prince Poudel",        class: "10 Technical" },
  { id: 79, name: "Poonsha Katwal",       class: "10 Technical" },
  { id: 80, name: "Prathar Subedi",       class: "10 Technical" },
  { id: 81, name: "Roshni Limbu",         class: "10 Technical" },
  { id: 82, name: "Sadikshya Khadka",     class: "10 Technical" },
  { id: 83, name: "Sahadev Chapagain",    class: "10 Technical" },
  { id: 84, name: "Samir Shrestha",       class: "10 Technical" },
  { id: 85, name: "Samriddhi Bhattarai",  class: "10 Technical" },
  { id: 86, name: "Samyog Magar",         class: "10 Technical" },
  { id: 87, name: "Sanjana Chaudhary",    class: "10 Technical" },
  { id: 88, name: "Saroj Bhattarai",      class: "10 Technical" },
  { id: 89, name: "Sonu Chouhan",         class: "10 Technical" },
  { id: 90, name: "Sujan Nepal",          class: "10 Technical" },
  { id: 91, name: "Sulav Shrestha",       class: "10 Technical" },
  { id: 92, name: "Sushil Kharel",        class: "10 Technical" },
  { id: 93, name: "Umanga Pokhrel",       class: "10 Technical" },

  // CLASS 11 — TECHNICAL
  { id: 94,  name: "Arusha Rai",              class: "11 Technical" },
  { id: 95,  name: "Anjan Basnet",            class: "11 Technical" },
  { id: 96,  name: "Apsana Shrestha",         class: "11 Technical" },
  { id: 97,  name: "Arpit Thapa",             class: "11 Technical" },
  { id: 98,  name: "Asham Khatiwada",         class: "11 Technical" },
  { id: 99,  name: "Ashish Murmu Satar",      class: "11 Technical" },
  { id: 100, name: "Ashmita Acharya",         class: "11 Technical" },
  { id: 101, name: "Basanta Chapagain",       class: "11 Technical" },
  { id: 102, name: "Bhojraj Chapagain",       class: "11 Technical" },
  { id: 103, name: "Binita Khatiwada",        class: "11 Technical" },
  { id: 104, name: "Bipin Kumar Das Tatma",   class: "11 Technical" },
  { id: 105, name: "Dikshya Tiwari",          class: "11 Technical" },
  { id: 106, name: "Isha Luintel",            class: "11 Technical" },
  { id: 107, name: "Januka Thapa",            class: "11 Technical" },
  { id: 108, name: "Khagendra Raj Karki",     class: "11 Technical" },
  { id: 109, name: "Kripaa Nepali Darnal",    class: "11 Technical" },
  { id: 110, name: "Kristina Katuwal",        class: "11 Technical" },
  { id: 111, name: "Mingma Sherpa",           class: "11 Technical" },
  { id: 112, name: "Nischal Adhikari",        class: "11 Technical" },
  { id: 113, name: "Nisha Kumari Rajbanshi",  class: "11 Technical" },
  { id: 114, name: "Nishub Bhattarai",        class: "11 Technical" },
  { id: 115, name: "Nisparsha Neupane",       class: "11 Technical" },
  { id: 116, name: "Parash Nepal",            class: "11 Technical" },
  { id: 117, name: "Paridhi Kunwar",          class: "11 Technical" },
  { id: 118, name: "Prabin Bhattarai",        class: "11 Technical" },
  { id: 119, name: "Pragyan Bhetwal",         class: "11 Technical" },
  { id: 120, name: "Prajal Ghorsane",         class: "11 Technical" },
  { id: 121, name: "Prapti Karki",            class: "11 Technical" },
  { id: 122, name: "Prekshya Khatiwada",      class: "11 Technical" },
  { id: 123, name: "Presis Dangal",           class: "11 Technical" },
  { id: 124, name: "Priyanka Basnet",         class: "11 Technical" },
  { id: 125, name: "Priyanshu Karki",         class: "11 Technical" },
  { id: 126, name: "Sabanil Upreti",          class: "11 Technical" },
  { id: 127, name: "Sagun Shrestha",          class: "11 Technical" },
  { id: 128, name: "Saksham Kafle",           class: "11 Technical" },
  { id: 129, name: "Sakshi Sharma",           class: "11 Technical" },
  { id: 130, name: "Samip Pariyar",           class: "11 Technical" },
  { id: 131, name: "Sandip Dahal",            class: "11 Technical" },
  { id: 132, name: "Sanskriti Kafle",         class: "11 Technical" },
  { id: 133, name: "Shishir Pokhrel",         class: "11 Technical" },
  { id: 134, name: "Shreestika Dangal",       class: "11 Technical" },
  { id: 135, name: "Siddhartha Gautam",       class: "11 Technical" },
  { id: 136, name: "Sital Ghimire",           class: "11 Technical" },
  { id: 137, name: "Suraj Chaudhary",         class: "11 Technical" },
  { id: 138, name: "Swikriti Dahal",          class: "11 Technical" },
  { id: 139, name: "Usap Gurung",             class: "11 Technical" },
  { id: 140, name: "Vesh Raj Katuwal",        class: "11 Technical" },
  { id: 141, name: "Yugin Dahal",             class: "11 Technical" },

  // CLASS 12 — TECHNICAL
  { id: 142, name: "Aagaman Raj Sigdel",   class: "12 Technical" },
  { id: 143, name: "Anmol Ghimire",        class: "12 Technical" },
  { id: 144, name: "Anni Kadel",           class: "12 Technical" },
  { id: 145, name: "Anshu Acharya",        class: "12 Technical" },
  { id: 146, name: "Anupam Dahal",         class: "12 Technical" },
  { id: 147, name: "Apson Khanal",         class: "12 Technical" },
  { id: 148, name: "Begam Thapa",          class: "12 Technical" },
  { id: 149, name: "Bhabesh Parajuli",     class: "12 Technical" },
  { id: 150, name: "Bibisha Bastola",      class: "12 Technical" },
  { id: 151, name: "Dinamra Dahal",        class: "12 Technical" },
  { id: 152, name: "Dinish Subedi",        class: "12 Technical" },
  { id: 153, name: "Dikshant Ghorasaini",  class: "12 Technical" },
  { id: 154, name: "Dinesh Tajpuriya",     class: "12 Technical" },
  { id: 155, name: "Ehssa Thapa",          class: "12 Technical" },
  { id: 156, name: "Isha Niroula",         class: "12 Technical" },
  { id: 157, name: "Ishwar Niroula",       class: "12 Technical" },
  { id: 158, name: "Jenish Acharya",       class: "12 Technical" },
  { id: 159, name: "Jenisha Majhi",        class: "12 Technical" },
  { id: 160, name: "Krisima Pandey",       class: "12 Technical" },
  { id: 161, name: "Krishna Koirala",      class: "12 Technical" },
  { id: 162, name: "Liza Mahat",           class: "12 Technical" },
  { id: 163, name: "Manjul Neupane",       class: "12 Technical" },
  { id: 164, name: "Nikisha Luitel",       class: "12 Technical" },
  { id: 165, name: "Nirvik Regmi",         class: "12 Technical" },
  { id: 166, name: "Nisum Lawati",         class: "12 Technical" },
  { id: 167, name: "Nivang Timsina",       class: "12 Technical" },
  { id: 168, name: "Ram Prasad Dangal",    class: "12 Technical" },
  { id: 169, name: "Rista Adhikari",       class: "12 Technical" },
  { id: 170, name: "Ritika Dhungel",       class: "12 Technical" },
  { id: 171, name: "Rohan Dhimal",         class: "12 Technical" },
  { id: 172, name: "Romi Bhandari",        class: "12 Technical" },
  { id: 173, name: "Sagar Dhungana",       class: "12 Technical" },
  { id: 174, name: "Samrat Bohora",        class: "12 Technical" },
  { id: 175, name: "Sayad Limbu",          class: "12 Technical" },
  { id: 176, name: "Siddhartha Dahal",     class: "12 Technical" },
  { id: 177, name: "Soraj Acharya",        class: "12 Technical" },
  { id: 178, name: "Suprim Pandey",        class: "12 Technical" },
];

const RESET_CODES = {};

export default function App() {
  const [screen, setScreen] = useState("login");
  const [user, setUser] = useState(null);
  const [loginEmail, setLoginEmail] = useState("");
  const [loginPass, setLoginPass] = useState("");
  const [loginError, setLoginError] = useState("");
  const [showPass, setShowPass] = useState(false);

  const [forgotEmail, setForgotEmail] = useState("");
  const [forgotStep, setForgotStep] = useState(1);
  const [forgotCode, setForgotCode] = useState("");
  const [enteredCode, setEnteredCode] = useState("");
  const [newPass, setNewPass] = useState("");
  const [confirmPass, setConfirmPass] = useState("");
  const [forgotMsg, setForgotMsg] = useState("");
  const [forgotError, setForgotError] = useState("");

  const [teachers, setTeachers] = useState(TEACHERS);
  const [activeTab, setActiveTab] = useState("homework");

  const [homeworks, setHomeworks] = useState([]);
  const [hwSubject, setHwSubject] = useState("");
  const [hwClass, setHwClass] = useState("");
  const [hwTitle, setHwTitle] = useState("");
  const [hwDesc, setHwDesc] = useState("");
  const [hwDue, setHwDue] = useState("");
  const [hwSuccess, setHwSuccess] = useState("");

  const [results, setResults] = useState([]);
  const [resSubject, setResSubject] = useState("");
  const [resStudent, setResStudent] = useState("");
  const [resExam, setResExam] = useState("");
  const [resMarks, setResMarks] = useState("");
  const [resTotal, setResTotal] = useState("");
  const [resSuccess, setResSuccess] = useState("");

  const [changePwOld, setChangePwOld] = useState("");
  const [changePwNew, setChangePwNew] = useState("");
  const [changePwConfirm, setChangePwConfirm] = useState("");
  const [changePwMsg, setChangePwMsg] = useState("");
  const [changePwErr, setChangePwErr] = useState("");

  const classes = ["9 Technical", "10 Technical", "11 Technical", "12 Technical"];
  const myStudents = user ? STUDENTS.filter(s => s.class === user.class + " Technical") : [];

  function handleLogin(e) {
    e.preventDefault();
    const found = teachers.find(t => t.email === loginEmail && t.password === loginPass);
    if (found) {
      setUser(found);
      setLoginError("");
      setHwSubject(found.subjects[0]);
      setResSubject(found.subjects[0]);
      setScreen("dashboard");
    } else {
      setLoginError("Invalid email or password.");
    }
  }

  function handleLogout() {
    setUser(null);
    setScreen("login");
    setLoginEmail("");
    setLoginPass("");
    setActiveTab("homework");
    setHwSuccess("");
    setResSuccess("");
    setChangePwMsg("");
    setChangePwErr("");
  }

  function handleForgotSend(e) {
    e.preventDefault();
    const found = teachers.find(t => t.email === forgotEmail);
    if (!found) { setForgotError("No account found with that email."); return; }
    const code = Math.floor(100000 + Math.random() * 900000).toString();
    RESET_CODES[forgotEmail] = code;
    setForgotCode(code);
    setForgotMsg(`Reset code sent! (Demo: your code is ${code})`);
    setForgotError("");
    setForgotStep(2);
  }

  function handleForgotVerify(e) {
    e.preventDefault();
    if (enteredCode !== forgotCode) { setForgotError("Incorrect code."); return; }
    setForgotError("");
    setForgotStep(3);
  }

  function handleForgotReset(e) {
    e.preventDefault();
    if (newPass.length < 6) { setForgotError("Password must be at least 6 characters."); return; }
    if (newPass !== confirmPass) { setForgotError("Passwords do not match."); return; }
    setTeachers(prev => prev.map(t => t.email === forgotEmail ? { ...t, password: newPass } : t));
    setForgotMsg("Password reset successful! You can now log in.");
    setForgotError("");
    setForgotStep(4);
  }

  function resetForgot() {
    setForgotStep(1); setForgotEmail(""); setEnteredCode(""); setNewPass(""); setConfirmPass(""); setForgotMsg(""); setForgotError(""); setForgotCode("");
  }

  function handleAddHomework(e) {
    e.preventDefault();
    setHomeworks(prev => [...prev, { id: Date.now(), teacher: user.name, subject: hwSubject, class: hwClass, title: hwTitle, description: hwDesc, due: hwDue, date: new Date().toLocaleDateString() }]);
    setHwTitle(""); setHwDesc(""); setHwDue(""); setHwClass("");
    setHwSuccess("Homework added successfully!");
    setTimeout(() => setHwSuccess(""), 3000);
  }

  function deleteHomework(id) {
    setHomeworks(prev => prev.filter(h => h.id !== id));
  }

  function calcGrade(marks, total) {
    const pct = (marks / total) * 100;
    if (pct >= 90) return "A+";
    if (pct >= 80) return "A";
    if (pct >= 70) return "B+";
    if (pct >= 60) return "B";
    if (pct >= 50) return "C";
    if (pct >= 40) return "D";
    return "F";
  }

  function handleAddResult(e) {
    e.preventDefault();
    const grade = calcGrade(Number(resMarks), Number(resTotal));
    const student = STUDENTS.find(s => s.id === Number(resStudent));
    setResults(prev => [...prev, { id: Date.now(), teacher: user.name, subject: resSubject, studentId: Number(resStudent), studentName: student.name, class: student.class, exam: resExam, marks: Number(resMarks), total: Number(resTotal), grade, date: new Date().toLocaleDateString() }]);
    setResStudent(""); setResExam(""); setResMarks(""); setResTotal("");
    setResSuccess("Result added successfully!");
    setTimeout(() => setResSuccess(""), 3000);
  }

  function deleteResult(id) {
    setResults(prev => prev.filter(r => r.id !== id));
  }

  function handleChangePassword(e) {
    e.preventDefault();
    setChangePwErr(""); setChangePwMsg("");
    const current = teachers.find(t => t.id === user.id);
    if (current.password !== changePwOld) { setChangePwErr("Current password is incorrect."); return; }
    if (changePwNew.length < 6) { setChangePwErr("New password must be at least 6 characters."); return; }
    if (changePwNew !== changePwConfirm) { setChangePwErr("Passwords do not match."); return; }
    setTeachers(prev => prev.map(t => t.id === user.id ? { ...t, password: changePwNew } : t));
    setUser(prev => ({ ...prev, password: changePwNew }));
    setChangePwOld(""); setChangePwNew(""); setChangePwConfirm("");
    setChangePwMsg("Password changed successfully!");
  }

  const myHomeworks = homeworks.filter(h => user && h.teacher === user.name);
  const myResults = results.filter(r => user && r.teacher === user.name);

  const gradeColor = g => {
    if (["A+","A"].includes(g)) return "#16a34a";
    if (["B+","B"].includes(g)) return "#2563eb";
    if (g === "C") return "#d97706";
    if (g === "D") return "#ea580c";
    return "#dc2626";
  };

  const styles = {
    page: { minHeight: "100vh", background: "linear-gradient(135deg, #0f0c29 0%, #302b63 50%, #24243e 100%)", fontFamily: "'Segoe UI', sans-serif", display: "flex", alignItems: "center", justifyContent: "center", padding: "20px" },
    card: { background: "rgba(255,255,255,0.05)", backdropFilter: "blur(20px)", border: "1px solid rgba(255,255,255,0.12)", borderRadius: "20px", padding: "40px", width: "100%", maxWidth: "440px", color: "#fff" },
    logo: { textAlign: "center", marginBottom: "32px" },
    logoIcon: { fontSize: "48px", marginBottom: "8px" },
    logoTitle: { fontSize: "26px", fontWeight: "700", background: "linear-gradient(90deg, #a78bfa, #60a5fa)", WebkitBackgroundClip: "text", WebkitTextFillColor: "transparent" },
    logoSub: { fontSize: "13px", color: "rgba(255,255,255,0.5)", marginTop: "4px" },
    label: { display: "block", fontSize: "13px", color: "rgba(255,255,255,0.7)", marginBottom: "6px", fontWeight: "500" },
    input: { width: "100%", padding: "12px 14px", background: "rgba(255,255,255,0.08)", border: "1px solid rgba(255,255,255,0.15)", borderRadius: "10px", color: "#fff", fontSize: "14px", boxSizing: "border-box", outline: "none", transition: "border 0.2s" },
    btn: { width: "100%", padding: "13px", background: "linear-gradient(135deg, #7c3aed, #2563eb)", border: "none", borderRadius: "10px", color: "#fff", fontSize: "15px", fontWeight: "600", cursor: "pointer", marginTop: "8px", letterSpacing: "0.3px" },
    btnSm: { padding: "8px 16px", background: "linear-gradient(135deg, #7c3aed, #2563eb)", border: "none", borderRadius: "8px", color: "#fff", fontSize: "13px", fontWeight: "600", cursor: "pointer" },
    btnGhost: { background: "none", border: "1px solid rgba(255,255,255,0.2)", borderRadius: "8px", color: "rgba(255,255,255,0.7)", padding: "8px 16px", fontSize: "13px", cursor: "pointer" },
    btnDanger: { padding: "6px 12px", background: "rgba(220,38,38,0.2)", border: "1px solid rgba(220,38,38,0.4)", borderRadius: "6px", color: "#fca5a5", fontSize: "12px", cursor: "pointer" },
    error: { background: "rgba(220,38,38,0.2)", border: "1px solid rgba(220,38,38,0.4)", borderRadius: "8px", padding: "10px 14px", fontSize: "13px", color: "#fca5a5", marginBottom: "16px" },
    success: { background: "rgba(22,163,74,0.2)", border: "1px solid rgba(22,163,74,0.4)", borderRadius: "8px", padding: "10px 14px", fontSize: "13px", color: "#86efac", marginBottom: "16px" },
    info: { background: "rgba(37,99,235,0.2)", border: "1px solid rgba(37,99,235,0.4)", borderRadius: "8px", padding: "10px 14px", fontSize: "13px", color: "#93c5fd", marginBottom: "16px" },
    link: { color: "#a78bfa", background: "none", border: "none", cursor: "pointer", fontSize: "13px", textDecoration: "underline" },
    divider: { borderColor: "rgba(255,255,255,0.1)", margin: "20px 0" },
  };

  // ── LOGIN ──────────────────────────────────────────
  if (screen === "login") return (
    <div style={styles.page}>
      <div style={styles.card}>
        <div style={styles.logo}>
          <div style={styles.logoIcon}>🏫</div>
          <div style={styles.logoTitle}>Teacher Portal</div>
          <div style={styles.logoSub}>School Management System</div>
        </div>
        {loginError && <div style={styles.error}>{loginError}</div>}
        <form onSubmit={handleLogin}>
          <div style={{ marginBottom: "18px" }}>
            <label style={styles.label}>Email address</label>
            <input style={styles.input} type="email" placeholder="yourname@gmail.com" value={loginEmail} onChange={e => setLoginEmail(e.target.value)} required />
          </div>
          <div style={{ marginBottom: "8px" }}>
            <label style={styles.label}>Password</label>
            <div style={{ position: "relative" }}>
              <input style={{ ...styles.input, paddingRight: "44px" }} type={showPass ? "text" : "password"} placeholder="Enter password" value={loginPass} onChange={e => setLoginPass(e.target.value)} required />
              <button type="button" onClick={() => setShowPass(p => !p)} style={{ position: "absolute", right: "12px", top: "50%", transform: "translateY(-50%)", background: "none", border: "none", color: "rgba(255,255,255,0.5)", cursor: "pointer", fontSize: "16px" }}>
                {showPass ? "🙈" : "👁"}
              </button>
            </div>
          </div>
          <div style={{ textAlign: "right", marginBottom: "18px" }}>
            <button type="button" style={styles.link} onClick={() => { resetForgot(); setScreen("forgot"); }}>Forgot password?</button>
          </div>
          <button style={styles.btn} type="submit">Sign In</button>
        </form>
        <div style={{ marginTop: "24px", padding: "16px", background: "rgba(255,255,255,0.04)", borderRadius: "10px", fontSize: "12px", color: "rgba(255,255,255,0.4)" }}>
        </div>
      </div>
    </div>
  );

  // ── FORGOT PASSWORD ────────────────────────────────
  if (screen === "forgot") return (
    <div style={styles.page}>
      <div style={styles.card}>
        <div style={styles.logo}>
          <div style={{ fontSize: "40px" }}>🔐</div>
          <div style={styles.logoTitle}>Reset Password</div>
          <div style={styles.logoSub}>
            {forgotStep === 1 && "Enter your registered Gmail"}
            {forgotStep === 2 && "Enter verification code"}
            {forgotStep === 3 && "Set new password"}
            {forgotStep === 4 && "All done!"}
          </div>
        </div>

        {forgotMsg && <div style={forgotStep === 4 ? styles.success : styles.info}>{forgotMsg}</div>}
        {forgotError && <div style={styles.error}>{forgotError}</div>}

        {forgotStep === 1 && (
          <form onSubmit={handleForgotSend}>
            <div style={{ marginBottom: "18px" }}>
              <label style={styles.label}>Your Gmail address</label>
              <input style={styles.input} type="email" placeholder="yourname@gmail.com" value={forgotEmail} onChange={e => { setForgotEmail(e.target.value); setForgotError(""); }} required />
            </div>
            <button style={styles.btn} type="submit">Send Reset Code</button>
          </form>
        )}

        {forgotStep === 2 && (
          <form onSubmit={handleForgotVerify}>
            <div style={{ marginBottom: "18px" }}>
              <label style={styles.label}>6-digit verification code</label>
              <input style={{ ...styles.input, letterSpacing: "6px", fontSize: "20px", textAlign: "center" }} type="text" maxLength={6} placeholder="000000" value={enteredCode} onChange={e => { setEnteredCode(e.target.value); setForgotError(""); }} required />
            </div>
            <button style={styles.btn} type="submit">Verify Code</button>
          </form>
        )}

        {forgotStep === 3 && (
          <form onSubmit={handleForgotReset}>
            <div style={{ marginBottom: "16px" }}>
              <label style={styles.label}>New password</label>
              <input style={styles.input} type="password" placeholder="Min. 6 characters" value={newPass} onChange={e => { setNewPass(e.target.value); setForgotError(""); }} required />
            </div>
            <div style={{ marginBottom: "18px" }}>
              <label style={styles.label}>Confirm new password</label>
              <input style={styles.input} type="password" placeholder="Repeat password" value={confirmPass} onChange={e => { setConfirmPass(e.target.value); setForgotError(""); }} required />
            </div>
            <button style={styles.btn} type="submit">Reset Password</button>
          </form>
        )}

        {forgotStep === 4 && (
          <button style={styles.btn} onClick={() => { setScreen("login"); resetForgot(); }}>Back to Login</button>
        )}

        {forgotStep !== 4 && (
          <div style={{ textAlign: "center", marginTop: "20px" }}>
            <button style={styles.link} onClick={() => { setScreen("login"); resetForgot(); }}>← Back to Login</button>
          </div>
        )}
      </div>
    </div>
  );

  // ── DASHBOARD ──────────────────────────────────────
  if (screen === "dashboard" && user) {
    const tabStyle = tab => ({
      padding: "10px 20px", border: "none", borderRadius: "8px", cursor: "pointer", fontSize: "14px", fontWeight: "600",
      background: activeTab === tab ? "linear-gradient(135deg,#7c3aed,#2563eb)" : "rgba(255,255,255,0.06)",
      color: activeTab === tab ? "#fff" : "rgba(255,255,255,0.55)",
      transition: "all 0.2s",
    });

    return (
      <div style={{ minHeight: "100vh", background: "linear-gradient(135deg, #0f0c29 0%, #302b63 50%, #24243e 100%)", fontFamily: "'Segoe UI', sans-serif", color: "#fff" }}>
        {/* Header */}
        <div style={{ background: "rgba(255,255,255,0.05)", borderBottom: "1px solid rgba(255,255,255,0.1)", padding: "0 24px", display: "flex", alignItems: "center", justifyContent: "space-between", height: "64px" }}>
          <div style={{ display: "flex", alignItems: "center", gap: "12px" }}>
            <span style={{ fontSize: "24px" }}>🏫</span>
            <span style={{ fontSize: "18px", fontWeight: "700", background: "linear-gradient(90deg,#a78bfa,#60a5fa)", WebkitBackgroundClip: "text", WebkitTextFillColor: "transparent" }}>Teacher Portal</span>
          </div>
          <div style={{ display: "flex", alignItems: "center", gap: "12px" }}>
            <div style={{ width: "36px", height: "36px", borderRadius: "50%", background: "linear-gradient(135deg,#7c3aed,#2563eb)", display: "flex", alignItems: "center", justifyContent: "center", fontSize: "13px", fontWeight: "700" }}>{user.avatar}</div>
            <div style={{ fontSize: "13px" }}>
              <div style={{ fontWeight: "600" }}>{user.name}</div>
              <div style={{ color: "rgba(255,255,255,0.5)", fontSize: "11px" }}>{user.email}</div>
              <div style={{ color: "rgba(255,255,255,0.4)", fontSize: "11px" }}>Class {user.class} | {user.stream}</div>
            </div>
            <button style={styles.btnGhost} onClick={handleLogout}>Logout</button>
          </div>
        </div>

        <div style={{ maxWidth: "900px", margin: "0 auto", padding: "28px 20px" }}>
          {/* Subject badges */}
          <div style={{ marginBottom: "24px", display: "flex", gap: "10px", flexWrap: "wrap", alignItems: "center" }}>
            <span style={{ fontSize: "13px", color: "rgba(255,255,255,0.5)" }}>Class {user.class} Technical — Your subjects:</span>
            {user.subjects.map(s => (
              <span key={s} style={{ background: "rgba(124,58,237,0.3)", border: "1px solid rgba(124,58,237,0.5)", borderRadius: "20px", padding: "4px 14px", fontSize: "13px", color: "#c4b5fd" }}>📚 {s}</span>
            ))}
          </div>

          {/* Tabs */}
          <div style={{ display: "flex", gap: "8px", marginBottom: "24px", flexWrap: "wrap" }}>
            {["homework", "results", "view_hw", "view_results", "settings"].map(tab => (
              <button key={tab} style={tabStyle(tab)} onClick={() => setActiveTab(tab)}>
                {{ homework: "➕ Add Homework", results: "📊 Add Result", view_hw: "📋 Homework List", view_results: "🏅 Results List", settings: "🔑 Change Password" }[tab]}
              </button>
            ))}
          </div>

          {/* ── ADD HOMEWORK ── */}
          {activeTab === "homework" && (
            <div style={{ background: "rgba(255,255,255,0.05)", border: "1px solid rgba(255,255,255,0.1)", borderRadius: "16px", padding: "28px" }}>
              <h2 style={{ margin: "0 0 24px", fontSize: "20px", fontWeight: "700" }}>➕ Add Homework</h2>
              {hwSuccess && <div style={styles.success}>{hwSuccess}</div>}
              <form onSubmit={handleAddHomework}>
                <div style={{ display: "grid", gridTemplateColumns: "1fr 1fr", gap: "16px", marginBottom: "16px" }}>
                  <div>
                    <label style={styles.label}>Subject</label>
                    <select style={{ ...styles.input, cursor: "pointer" }} value={hwSubject} onChange={e => setHwSubject(e.target.value)} required>
                      {user.subjects.map(s => <option key={s} value={s} style={{ background: "#1e1b4b" }}>{s}</option>)}
                    </select>
                  </div>
                  <div>
                    <label style={styles.label}>Class</label>
                    <select style={{ ...styles.input, cursor: "pointer" }} value={hwClass} onChange={e => setHwClass(e.target.value)} required>
                      <option value="" style={{ background: "#1e1b4b" }}>Select class</option>
                      {classes.map(c => <option key={c} value={c} style={{ background: "#1e1b4b" }}>{c}</option>)}
                    </select>
                  </div>
                </div>
                <div style={{ marginBottom: "16px" }}>
                  <label style={styles.label}>Homework Title</label>
                  <input style={styles.input} type="text" placeholder="e.g. Chapter 5 Exercise" value={hwTitle} onChange={e => setHwTitle(e.target.value)} required />
                </div>
                <div style={{ marginBottom: "16px" }}>
                  <label style={styles.label}>Description</label>
                  <textarea style={{ ...styles.input, minHeight: "90px", resize: "vertical" }} placeholder="Homework details..." value={hwDesc} onChange={e => setHwDesc(e.target.value)} required />
                </div>
                <div style={{ marginBottom: "20px" }}>
                  <label style={styles.label}>Due Date</label>
                  <input style={styles.input} type="date" value={hwDue} onChange={e => setHwDue(e.target.value)} required />
                </div>
                <button style={styles.btn} type="submit">Add Homework</button>
              </form>
            </div>
          )}

          {/* ── ADD RESULT ── */}
          {activeTab === "results" && (
            <div style={{ background: "rgba(255,255,255,0.05)", border: "1px solid rgba(255,255,255,0.1)", borderRadius: "16px", padding: "28px" }}>
              <h2 style={{ margin: "0 0 24px", fontSize: "20px", fontWeight: "700" }}>📊 Add Result</h2>
              {resSuccess && <div style={styles.success}>{resSuccess}</div>}
              <form onSubmit={handleAddResult}>
                <div style={{ display: "grid", gridTemplateColumns: "1fr 1fr", gap: "16px", marginBottom: "16px" }}>
                  <div>
                    <label style={styles.label}>Subject</label>
                    <select style={{ ...styles.input, cursor: "pointer" }} value={resSubject} onChange={e => setResSubject(e.target.value)} required>
                      {user.subjects.map(s => <option key={s} value={s} style={{ background: "#1e1b4b" }}>{s}</option>)}
                    </select>
                  </div>
                  <div>
                    <label style={styles.label}>Student</label>
                    <select style={{ ...styles.input, cursor: "pointer" }} value={resStudent} onChange={e => setResStudent(e.target.value)} required>
                      <option value="" style={{ background: "#1e1b4b" }}>Select student</option>
                      {myStudents.map(s => <option key={s.id} value={s.id} style={{ background: "#1e1b4b" }}>{s.name}</option>)}
                    </select>
                  </div>
                </div>
                <div style={{ marginBottom: "16px" }}>
                  <label style={styles.label}>Exam / Test Name</label>
                  <input style={styles.input} type="text" placeholder="e.g. Unit Test 1, Final Exam" value={resExam} onChange={e => setResExam(e.target.value)} required />
                </div>
                <div style={{ display: "grid", gridTemplateColumns: "1fr 1fr", gap: "16px", marginBottom: "20px" }}>
                  <div>
                    <label style={styles.label}>Marks Obtained</label>
                    <input style={styles.input} type="number" min="0" placeholder="e.g. 78" value={resMarks} onChange={e => setResMarks(e.target.value)} required />
                  </div>
                  <div>
                    <label style={styles.label}>Total Marks</label>
                    <input style={styles.input} type="number" min="1" placeholder="e.g. 100" value={resTotal} onChange={e => setResTotal(e.target.value)} required />
                  </div>
                </div>
                {resMarks && resTotal && Number(resTotal) > 0 && (
                  <div style={{ marginBottom: "16px", padding: "12px 16px", background: "rgba(255,255,255,0.06)", borderRadius: "10px", display: "flex", gap: "16px", alignItems: "center" }}>
                    <span style={{ fontSize: "13px", color: "rgba(255,255,255,0.6)" }}>Auto Grade:</span>
                    <span style={{ fontSize: "22px", fontWeight: "700", color: gradeColor(calcGrade(Number(resMarks), Number(resTotal))) }}>{calcGrade(Number(resMarks), Number(resTotal))}</span>
                    <span style={{ fontSize: "13px", color: "rgba(255,255,255,0.5)" }}>({((Number(resMarks) / Number(resTotal)) * 100).toFixed(1)}%)</span>
                  </div>
                )}
                <button style={styles.btn} type="submit">Save Result</button>
              </form>
            </div>
          )}

          {/* ── VIEW HOMEWORK ── */}
          {activeTab === "view_hw" && (
            <div style={{ background: "rgba(255,255,255,0.05)", border: "1px solid rgba(255,255,255,0.1)", borderRadius: "16px", padding: "28px" }}>
              <h2 style={{ margin: "0 0 20px", fontSize: "20px", fontWeight: "700" }}>📋 My Homework ({myHomeworks.length})</h2>
              {myHomeworks.length === 0 ? (
                <div style={{ textAlign: "center", padding: "40px", color: "rgba(255,255,255,0.3)", fontSize: "15px" }}>No homework added yet.</div>
              ) : (
                <div style={{ display: "flex", flexDirection: "column", gap: "12px" }}>
                  {myHomeworks.map(hw => (
                    <div key={hw.id} style={{ background: "rgba(255,255,255,0.04)", border: "1px solid rgba(255,255,255,0.1)", borderRadius: "12px", padding: "16px" }}>
                      <div style={{ display: "flex", justifyContent: "space-between", alignItems: "flex-start" }}>
                        <div style={{ flex: 1 }}>
                          <div style={{ display: "flex", gap: "8px", alignItems: "center", marginBottom: "6px" }}>
                            <span style={{ background: "rgba(124,58,237,0.3)", border: "1px solid rgba(124,58,237,0.5)", borderRadius: "6px", padding: "2px 10px", fontSize: "12px", color: "#c4b5fd" }}>{hw.subject}</span>
                            <span style={{ background: "rgba(37,99,235,0.3)", border: "1px solid rgba(37,99,235,0.5)", borderRadius: "6px", padding: "2px 10px", fontSize: "12px", color: "#93c5fd" }}>Class {hw.class}</span>
                          </div>
                          <div style={{ fontWeight: "600", fontSize: "15px", marginBottom: "4px" }}>{hw.title}</div>
                          <div style={{ fontSize: "13px", color: "rgba(255,255,255,0.55)", marginBottom: "6px" }}>{hw.description}</div>
                          <div style={{ fontSize: "12px", color: "rgba(255,255,255,0.4)" }}>📅 Due: {hw.due} &nbsp;|&nbsp; Added: {hw.date}</div>
                        </div>
                        <button style={styles.btnDanger} onClick={() => deleteHomework(hw.id)}>Delete</button>
                      </div>
                    </div>
                  ))}
                </div>
              )}
            </div>
          )}

          {/* ── VIEW RESULTS ── */}
          {activeTab === "view_results" && (
            <div style={{ background: "rgba(255,255,255,0.05)", border: "1px solid rgba(255,255,255,0.1)", borderRadius: "16px", padding: "28px" }}>
              <h2 style={{ margin: "0 0 20px", fontSize: "20px", fontWeight: "700" }}>🏅 My Results ({myResults.length})</h2>
              {myResults.length === 0 ? (
                <div style={{ textAlign: "center", padding: "40px", color: "rgba(255,255,255,0.3)", fontSize: "15px" }}>No results added yet.</div>
              ) : (
                <div style={{ display: "flex", flexDirection: "column", gap: "12px" }}>
                  {myResults.map(r => (
                    <div key={r.id} style={{ background: "rgba(255,255,255,0.04)", border: "1px solid rgba(255,255,255,0.1)", borderRadius: "12px", padding: "16px" }}>
                      <div style={{ display: "flex", justifyContent: "space-between", alignItems: "center" }}>
                        <div style={{ flex: 1 }}>
                          <div style={{ display: "flex", gap: "8px", alignItems: "center", marginBottom: "6px" }}>
                            <span style={{ background: "rgba(124,58,237,0.3)", border: "1px solid rgba(124,58,237,0.5)", borderRadius: "6px", padding: "2px 10px", fontSize: "12px", color: "#c4b5fd" }}>{r.subject}</span>
                            <span style={{ background: "rgba(255,255,255,0.06)", borderRadius: "6px", padding: "2px 10px", fontSize: "12px", color: "rgba(255,255,255,0.6)" }}>Class {r.class}</span>
                          </div>
                          <div style={{ fontWeight: "600", fontSize: "15px" }}>{r.studentName}</div>
                          <div style={{ fontSize: "13px", color: "rgba(255,255,255,0.55)", margin: "3px 0" }}>{r.exam}</div>
                          <div style={{ fontSize: "13px" }}>
                            Marks: <strong>{r.marks}/{r.total}</strong>
                            <span style={{ marginLeft: "8px", color: "rgba(255,255,255,0.4)" }}>({((r.marks/r.total)*100).toFixed(1)}%)</span>
                            <span style={{ marginLeft: "12px", fontWeight: "700", color: gradeColor(r.grade), fontSize: "16px" }}>{r.grade}</span>
                          </div>
                          <div style={{ fontSize: "12px", color: "rgba(255,255,255,0.35)", marginTop: "4px" }}>Added: {r.date}</div>
                        </div>
                        <button style={styles.btnDanger} onClick={() => deleteResult(r.id)}>Delete</button>
                      </div>
                    </div>
                  ))}
                </div>
              )}
            </div>
          )}

          {/* ── CHANGE PASSWORD ── */}
          {activeTab === "settings" && (
            <div style={{ background: "rgba(255,255,255,0.05)", border: "1px solid rgba(255,255,255,0.1)", borderRadius: "16px", padding: "28px", maxWidth: "460px" }}>
              <h2 style={{ margin: "0 0 24px", fontSize: "20px", fontWeight: "700" }}>🔑 Change Password</h2>
              {changePwErr && <div style={styles.error}>{changePwErr}</div>}
              {changePwMsg && <div style={styles.success}>{changePwMsg}</div>}
              <form onSubmit={handleChangePassword}>
                <div style={{ marginBottom: "16px" }}>
                  <label style={styles.label}>Current Password</label>
                  <input style={styles.input} type="password" placeholder="Enter current password" value={changePwOld} onChange={e => { setChangePwOld(e.target.value); setChangePwErr(""); setChangePwMsg(""); }} required />
                </div>
                <div style={{ marginBottom: "16px" }}>
                  <label style={styles.label}>New Password</label>
                  <input style={styles.input} type="password" placeholder="Min. 6 characters" value={changePwNew} onChange={e => { setChangePwNew(e.target.value); setChangePwErr(""); setChangePwMsg(""); }} required />
                </div>
                <div style={{ marginBottom: "22px" }}>
                  <label style={styles.label}>Confirm New Password</label>
                  <input style={styles.input} type="password" placeholder="Repeat new password" value={changePwConfirm} onChange={e => { setChangePwConfirm(e.target.value); setChangePwErr(""); setChangePwMsg(""); }} required />
                </div>
                <button style={styles.btn} type="submit">Update Password</button>
              </form>
            </div>
          )}
        </div>
      </div>
    );
  }

  return null;
}
