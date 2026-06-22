import React, { useState, useEffect } from 'react';
import ReactDOM from 'react-dom/client';

export default function App() {
    // Global Navigation & Application State Machine
    const [view, setView] = useState('login'); // Screens: 'login' | 'dashboard' | 'attendance' | 'monthly'
    const [teacher, setTeacher] = useState(null);
    const [selectedClass, setSelectedClass] = useState(null);
    const [selectedDate, setSelectedDate] = useState(new Date().toISOString().split('T')[0]);
    const [loginError, setLoginError] = useState('');
    const [liveTime, setLiveTime] = useState('--:--:--');

    // Dynamic Module Sub-States
    const [attendance, setAttendance] = useState({});
    const [holidays, setHolidays] = useState({});
    const [holidayModal, setHolidayModal] = useState(false);
    const [holidayReason, setHolidayReason] = useState('');
    const [monthView, setMonthView] = useState(new Date().toISOString().slice(0, 7));
    const [pendingSave, setPendingSave] = useState(false);
    const [saveFlash, setSaveFlash] = useState(false);

    // Mock Database Layer
    const mockTeacherData = {
        name: "Basanta Chapagain",
        role: "Technical Stream Instructor",
        classes: [
            { id: "10-TECH", name: "Class 10 (Technical)", students: ["Aarav Sharma", "Bipana Thapa", "Sanjay Chapagain", "Deepa Rai", "Manish Khadka"] },
            { id: "11-COMP", name: "Class 11 (Computer Science)", students: ["Ankit Luitel", "Pooja Karki", "Rohan Shrestha", "Sarita Dhakal"] }
        ]
    };

    // Keep clock updating in background to prevent interface freezes
    useEffect(() => {
        const timer = setInterval(() => {
            const now = new Date();
            setLiveTime(now.toLocaleTimeString('en-US', { hour12: false }));
        }, 1000);
        return () => clearInterval(timer);
    }, []);

    const handleLogin = (username, password) => {
        setLoginError('');
        if (username.trim().toLowerCase() === 'admin' && password === 'password') {
            setTeacher(mockTeacherData);
            setView('dashboard');
        } else {
            setLoginError('Invalid verification key or security credentials.');
        }
    };

    const handleLogout = () => {
        setTeacher(null);
        setSelectedClass(null);
        setView('login');
    };

    const getStatus = (studentName) => {
        const key = `${selectedClass?.id}_${selectedDate}`;
        return attendance[key]?.[studentName] || 'Unmarked';
    };

    const setStatus = (studentName, newStatus) => {
        const key = `${selectedClass?.id}_${selectedDate}`;
        setAttendance(prev => ({
            ...prev,
            [key]: {
                ...(prev[key] || {}),
                [studentName]: newStatus
            }
        }));
    };

    const markAll = (status) => {
        if (!selectedClass) return;
        const key = `${selectedClass.id}_${selectedDate}`;
        const updatedSheet = {};
        selectedClass.students.forEach(s => {
            updatedSheet[s] = status;
        });
        setAttendance(prev => ({ ...prev, [key]: updatedSheet }));
    };

    const isHoliday = () => holidays[selectedDate] ? true : false;

    const markHoliday = () => {
        if (!holidayReason.trim()) return;
        setHolidays(prev => ({ ...prev, [selectedDate]: holidayReason }));
        setHolidayModal(false);
        setHolidayReason('');
    };

    const removeHoliday = () => {
        setHolidays(prev => {
            const copy = { ...prev };
            delete copy[selectedDate];
            return copy;
        });
    };

    const saveAttendance = () => {
        setPendingSave(true);
        setTimeout(() => {
            setPendingSave(false);
            setSaveFlash(true);
            setTimeout(() => setSaveFlash(false), 2500);
        }, 800);
    };

    const presentCount = selectedClass?.students.filter(s => getStatus(s) === 'Present').length || 0;
    const absentCount = selectedClass?.students.filter(s => getStatus(s) === 'Absent').length || 0;
    const lateCount = selectedClass?.students.filter(s => getStatus(s) === 'Late').length || 0;
    const unmarkedCount = selectedClass?.students.filter(s => getStatus(s) === 'Unmarked').length || 0;

    if (view === "login") {
        return <LoginScreen onLogin={handleLogin} error={loginError} />;
    }

    if (!teacher) return null;

    if (view === "monthly") {
        return (
            <MonthlyReport
                teacher={teacher}
                attendance={attendance}
                holidays={holidays}
                monthView={monthView}
                setMonthView={setMonthView}
                onBack={() => setView("dashboard")}
                liveTime={liveTime}
            />
        );
    }

    if (view === "attendance" && selectedClass) {
        return (
            <AttendanceView
                teacher={teacher}
                selectedClass={selectedClass}
                selectedDate={selectedDate}
                setSelectedDate={setSelectedDate}
                getStatus={getStatus}
                setStatus={setStatus}
                markAll={markAll}
                presentCount={presentCount}
                absentCount={absentCount}
                lateCount={lateCount}
                unmarkedCount={unmarkedCount}
                isHoliday={isHoliday}
                holidays={holidays}
                holidayModal={holidayModal}
                setHolidayModal={setHolidayModal}
                holidayReason={holidayReason}
                setHolidayReason={setHolidayReason}
                markHoliday={markHoliday}
                removeHoliday={removeHoliday}
                saveAttendance={saveAttendance}
                saveFlash={saveFlash}
                pendingSave={pendingSave}
                onBack={() => setView("dashboard")}
                onMonthly={() => setView("monthly")}
                liveTime={liveTime}
            />
        );
    }

    return (
        <Dashboard
            teacher={teacher}
            onLogout={handleLogout}
            onOpenClass={cls => { setSelectedClass(cls); setView("attendance"); }}
            onMonthly={() => setView("monthly")}
            attendance={attendance}
            holidays={holidays}
            today={new Date().toISOString().split('T')[0]}
            liveTime={liveTime}
        />
    );
}

/* ═══════════════════════════ SUB-COMPONENTS ═══════════════════════════ */

function LoginScreen({ onLogin, error }) {
    const [user, setUser] = useState('');
    const [pass, setPass] = useState('');

    const handleSubmit = (e) => {
        e.preventDefault();
        onLogin(user, pass);
    };

    return (
        <div style={{ minHeight: '100vh', display: 'flex', alignItems: 'center', justifyContent: 'center', background: '#0a0a0f', padding: '20px', fontFamily: 'sans-serif' }}>
            <div style={{ width: '100%', maxWidth: '400px', background: '#111118', border: '1px solid #222', borderRadius: '16px', padding: '32px', color: '#fff' }}>
                <div style={{ textAlign: 'center', marginBottom: '24px' }}>
                    <h2 style={{ fontSize: '22px', fontWeight: '700', color: '#fff' }}>SIMS Portal Login</h2>
                    <p style={{ fontSize: '13px', color: '#666', marginTop: '4px' }}>Saraswati Secondary School</p>
                </div>
                {error && <div style={{ background: 'rgba(248,113,113,0.1)', border: '1px solid rgba(248,113,113,0.2)', color: '#f87171', padding: '10px', borderRadius: '8px', fontSize: '13px', marginBottom: '16px', textAlign: 'center' }}>{error}</div>}
                <form onSubmit={handleSubmit}>
                    <div style={{ marginBottom: '16px' }}>
                        <label style={{ display: 'block', fontSize: '13px', color: '#888', marginBottom: '6px' }}>Teacher Username</label>
                        <input type="text" value={user} onChange={e => setUser(e.target.value)} style={{ width: '100%', height: '44px', background: '#18181f', border: '1px solid #333', borderRadius: '8px', padding: '0 12px', color: '#fff', fontSize: '14px', outline: 'none' }} required placeholder="Enter username"/>
                    </div>
                    <div style={{ marginBottom: '20px' }}>
                        <label style={{ display: 'block', fontSize: '13px', color: '#888', marginBottom: '6px' }}>Access Password</label>
                        <input type="password" value={pass} onChange={e => setPass(e.target.value)} style={{ width: '100%', height: '44px', background: '#18181f', border: '1px solid #333', borderRadius: '8px', padding: '0 12px', color: '#fff', fontSize: '14px', outline: 'none' }} required placeholder="••••••••"/>
                    </div>
                    <button type="submit" style={{ width: '100%', height: '44px', background: '#7B6EF6', color: '#fff', border: 'none', borderRadius: '8px', fontWeight: '600', cursor: 'pointer', fontSize: '14px' }}>Verify Portal Access</button>
                </form>
            </div>
        </div>
    );
}

function Dashboard({ teacher, onLogout, onOpenClass, onMonthly, liveTime }) {
    return (
        <div style={{ background: '#f4f6f9', minHeight: '100vh', padding: '24px', fontFamily: 'sans-serif' }}>
            <div style={{ maxWidth: '1000px', margin: '0 auto' }}>
                <div style={{ display: 'flex', justifyContent: 'space-between', alignItems: 'center', background: '#0b1929', color: '#fff', padding: '16px 24px', borderRadius: '12px', marginBottom: '24px' }}>
                    <div>
                        <h2 style={{ fontSize: '18px', fontWeight: '700' }}>{teacher.name}</h2>
                        <p style={{ fontSize: '12px', color: '#8af' }}>{teacher.role}</p>
                    </div>
                    <div style={{ display: 'flex', alignItems: 'center', gap: '16px' }}>
                        <span style={{ fontSize: '13px', background: 'rgba(255,255,255,0.1)', padding: '6px 12px', borderRadius: '20px' }}>{liveTime}</span>
                        <button onClick={onLogout} style={{ background: '#dc3545', color: '#fff', border: 'none', padding: '6px 14px', borderRadius: '6px', cursor: 'pointer', fontSize: '13px' }}>Logout</button>
                    </div>
                </div>

                <div style={{ display: 'flex', justifyContent: 'space-between', alignItems: 'center', marginBottom: '16px' }}>
                    <h3 style={{ fontSize: '16px', color: '#333' }}>Assigned Class Directories</h3>
                    <button onClick={onMonthly} style={{ background: '#0f7a6e', color: '#fff', border: 'none', padding: '8px 16px', borderRadius: '6px', cursor: 'pointer', fontSize: '13px', fontWeight: '600' }}>View Monthly Matrix</button>
                </div>

                <div style={{ display: 'grid', gridTemplateColumns: 'repeat(auto-fit, minmax(300px, 1fr))', gap: '16px' }}>
                    {teacher.classes.map(cls => (
                        <div key={cls.id} style={{ background: '#fff', border: '1px solid #e1e5eb', borderRadius: '12px', padding: '20px', display: 'flex', flexDirection: 'column', justifycontent: 'space-between' }}>
                            <div>
                                <h4 style={{ fontSize: '16px', color: '#0b1929', fontWeight: '700' }}>{cls.name}</h4>
                                <p style={{ fontSize: '13px', color: '#777', marginTop: '4px' }}>Total Registered Base: {cls.students.length} Students</p>
                            </div>
                            <button onClick={() => onOpenClass(cls)} style={{ marginTop: '16px', background: '#1648c8', color: '#fff', border: 'none', padding: '10px', borderRadius: '8px', cursor: 'pointer', fontWeight: '600', fontSize: '13px' }}>Open Roll Call Registry</button>
                        </div>
                    ))}
                </div>
            </div>
        </div>
    );
}

function AttendanceView({
    selectedClass, selectedDate, setSelectedDate, getStatus, setStatus, markAll,
    presentCount, absentCount, lateCount, unmarkedCount, isHoliday, holidays,
    holidayModal, setHolidayModal, holidayReason, setHolidayReason, markHoliday, removeHoliday,
    saveAttendance, saveFlash, pendingSave, onBack
}) {
    return (
        <div style={{ background: '#f4f6f9', minHeight: '100vh', padding: '24px', fontFamily: 'sans-serif', color: '#333' }}>
            <div style={{ maxWidth: '800px', margin: '0 auto', background: '#fff', borderRadius: '16px', border: '1px solid #e1e5eb', padding: '24px', boxShadow: '0 4px 12px rgba(0,0,0,0.02)' }}>
                <div style={{ display: 'flex', justifyContent: 'space-between', alignItems: 'center', marginBottom: '20px', borderBottom: '1px solid #eee', paddingBottom: '12px' }}>
                    <button onClick={onBack} style={{ background: '#e1e5eb', border: 'none', padding: '8px 14px', borderRadius: '6px', cursor: 'pointer', fontSize: '13px', fontWeight: '600' }}>← Back to Overview</button>
                    <h3 style={{ fontSize: '18px', fontWeight: '700', color: '#0b1929' }}>{selectedClass.name}</h3>
                </div>

                <div style={{ display: 'flex', flexWrap: 'wrap', gap: '12px', justifyContent: 'space-between', alignItems: 'center', marginBottom: '20px', background: '#f8fafc', padding: '16px', borderRadius: '12px' }}>
                    <div>
                        <label style={{ fontSize: '12px', color: '#666', display: 'block', marginBottom: '4px' }}>Target Date Tracker</label>
                        <input type="date" value={selectedDate} onChange={e => setSelectedDate(e.target.value)} style={{ height: '36px', padding: '0 8px', borderRadius: '6px', border: '1px solid #ccc', outline: 'none' }}/>
                    </div>
                    <div style={{ display: 'flex', gap: '8px' }}>
                        {isHoliday() ? (
                            <button onClick={removeHoliday} style={{ background: '#dc3545', color: '#fff', border: 'none', padding: '0 16px', height: '36px', borderRadius: '6px', cursor: 'pointer', fontSize: '13px', fontWeight: '600' }}>Remove Holiday State</button>
                        ) : (
                            <button onClick={() => setHolidayModal(true)} style={{ background: '#e9a614', color: '#fff', border: 'none', padding: '0 16px', height: '36px', borderRadius: '6px', cursor: 'pointer', fontSize: '13px', fontWeight: '600' }}>Declare Holiday</button>
                        )}
                    </div>
                </div>

                {isHoliday() && (
                    <div style={{ background: 'rgba(233,166,20,0.1)', border: '1px solid #e9a614', borderRadius: '8px', padding: '12px 16px', color: '#b67a00', fontSize: '14px', fontWeight: '500', marginBottom: '20px' }}>
                        <strong>Institution Holiday Marked:</strong> {holidays[selectedDate]}
                    </div>
                )}

                <div style={{ display: 'grid', gridTemplateColumns: 'repeat(4, 1fr)', gap: '10px', marginBottom: '20px', textAlign: 'center' }}>
                    <div style={{ background: '#ecfdf5', color: '#059669', padding: '10px', borderRadius: '8px' }}><div style={{ fontSize: '18px', fontWeight: '700' }}>{presentCount}</div><div style={{ fontSize: '11px' }}>Present</div></div>
                    <div style={{ background: '#fef2f2', color: '#dc2626', padding: '10px', borderRadius: '8px' }}><div style={{ fontSize: '18px', fontWeight: '700' }}>{absentCount}</div><div style={{ fontSize: '11px' }}>Absent</div></div>
                    <div style={{ background: '#fffbeb', color: '#d97706', padding: '10px', borderRadius: '8px' }}><div style={{ fontSize: '18px', fontWeight: '700' }}>{lateCount}</div><div style={{ fontSize: '11px' }}>Late</div></div>
                    <div style={{ background: '#f8fafc', color: '#64748b', padding: '10px', borderRadius: '8px' }}><div style={{ fontSize: '18px', fontWeight: '700' }}>{unmarkedCount}</div><div style={{ fontSize: '11px' }}>Unmarked</div></div>
                </div>

                {!isHoliday() && (
                    <div style={{ display: 'flex', gap: '8px', marginBottom: '16px' }}>
                        <button onClick={() => markAll('Present')} style={{ background: 'none', border: '1px solid #059669', color: '#059669', padding: '6px 12px', borderRadius: '6px', fontSize: '12px', cursor: 'pointer', fontWeight: '600' }}>All Present</button>
                        <button onClick={() => markAll('Absent')} style={{ background: 'none', border: '1px solid #dc2626', color: '#dc2626', padding: '6px 12px', borderRadius: '6px', fontSize: '12px', cursor: 'pointer', fontWeight: '600' }}>All Absent</button>
                    </div>
                )}

                <div style={{ border: '1px solid #e1e5eb', borderRadius: '12px', overflow: 'hidden', marginBottom: '24px' }}>
                    {selectedClass.students.map((student, idx) => {
                        const status = getStatus(student);
                        return (
                            <div key={student} style={{ display: 'flex', justifyContent: 'space-between', alignItems: 'center', padding: '12px 16px', borderBottom: idx !== selectedClass.students.length - 1 ? '1px solid #eee' : 'none', background: isHoliday() ? '#fafafa' : '#fff' }}>
                                <span style={{ fontStyle: 'normal', fontSize: '14px', fontWeight: '500', color: isHoliday() ? '#999' : '#333' }}>{idx + 1}. {student}</span>
                                {!isHoliday() ? (
                                    <div style={{ display: 'flex', gap: '4px' }}>
                                        {['Present', 'Absent', 'Late'].map(st => {
                                            const isActive = status === st;
                                            let bg = '#f1f5f9', color = '#475569';
                                            if (isActive && st === 'Present') { bg = '#10b981'; color = '#fff'; }
                                            if (isActive && st === 'Absent') { bg = '#ef4444'; color = '#fff'; }
                                            if (isActive && st === 'Late') { bg = '#f59e0b'; color = '#fff'; }
                                            return (
                                                <button key={st} onClick={() => setStatus(student, st)} style={{ border: 'none', background: bg, color: color, padding: '6px 12px', borderRadius: '6px', fontSize: '12px', fontWeight: '600', cursor: 'pointer' }}>{st}</button>
                                            );
                                        })}
                                    </div>
                                ) : (
                                    <span style={{ fontSize: '12px', color: '#b67a00', fontWeight: '600' }}>Holiday Exclusion</span>
                                )}
                            </div>
                        );
                    })}
                </div>

                <div style={{ display: 'flex', justifyContent: 'flex-end', gap: '12px', alignItems: 'center' }}>
                    {saveFlash && <span style={{ fontSize: '13px', color: '#059669', fontWeight: '600' }}>✓ Commit Sequence Finalized Successfully</span>}
                    <button onClick={saveAttendance} disabled={pendingSave} style={{ background: '#10b981', color: '#fff', border: 'none', padding: '12px 24px', borderRadius: '8px', cursor: 'pointer', fontWeight: '600', fontSize: '14px', opacity: pendingSave ? 0.6 : 1 }}>
                        {pendingSave ? 'Synchronizing State...' : 'Commit Verification Changes'}
                    </button>
                </div>
            </div>

            {holidayModal && (
                <div style={{ position: 'fixed', inset: 0, background: 'rgba(0,0,0,0.5)', display: 'flex', alignItems: 'center', justifyContent: 'center', zIndex: 1000, padding: '20px' }}>
                    <div style={{ background: '#fff', borderRadius: '12px', width: '100%', maxWidth: '400px', padding: '24px' }}>
                        <h4 style={{ fontSize: '16px', fontWeight: '700', marginBottom: '12px' }}>Declare Institutional Exception</h4>
                        <input type="text" value={holidayReason} onChange={e => setHolidayReason(e.target.value)} placeholder="Reason (e.g., Dashain Festival, Winter Recess)" style={{ width: '100%', height: '40px', padding: '0 10px', borderRadius: '6px', border: '1px solid #ccc', outline: 'none', marginBottom: '16px' }}/>
                        <div style={{ display: 'flex', justifyContent: 'flex-end', gap: '8px' }}>
                            <button onClick={() => setHolidayModal(false)} style={{ background: '#e1e5eb', border: 'none', padding: '8px 16px', borderRadius: '6px', cursor: 'pointer', fontSize: '13px' }}>Cancel</button>
                            <button onClick={markHoliday} style={{ background: '#e9a614', color: '#fff', border: 'none', padding: '8px 16px', borderRadius: '6px', cursor: 'pointer', fontSize: '13px', fontWeight: '600' }}>Apply Lock</button>
                        </div>
                    </div>
                </div>
            )}
        </div>
    );
}

function MonthlyReport({ teacher, attendance, holidays, monthView, setMonthView, onBack }) {
    const year = parseInt(monthView.split('-')[0]);
    const month = parseInt(monthView.split('-')[1]);
    const daysInMonth = new Date(year, month, 0).getDate();
    const daysArray = Array.from({ length: daysInMonth }, (_, i) => i + 1);

    const activeClass = teacher.classes[0];

    return (
        <div style={{ background: '#f4f6f9', minHeight: '100vh', padding: '24px', fontFamily: 'sans-serif', color: '#333' }}>
            <div style={{ maxWidth: '1000px', margin: '0 auto', background: '#fff', borderRadius: '16px', padding: '24px', border: '1px solid #e1e5eb' }}>
                <div style={{ display: 'flex', justifyContent: 'space-between', alignItems: 'center', marginBottom: '20px' }}>
                    <button onClick={onBack} style={{ background: '#e1e5eb', border: 'none', padding: '8px 14px', borderRadius: '6px', cursor: 'pointer', fontSize: '13px', fontWeight: '600' }}>← Back to Dashboard</button>
                    <div style={{ display: 'flex', alignItems: 'center', gap: '8px' }}>
                        <span style={{ fontSize: '13px', color: '#666' }}>Active Month:</span>
                        <input type="month" value={monthView} onChange={e => setMonthView(e.target.value)} style={{ padding: '4px 8px', borderRadius: '6px', border: '1px solid #ccc' }}/>
                    </div>
                </div>

                <h3 style={{ fontSize: '18px', fontWeight: '700', marginBottom: '6px' }}>Monthly Matrix Overview</h3>
                <p style={{ fontSize: '13px', color: '#666', marginBottom: '20px' }}>Dataset Context: {activeClass.name}</p>

                <div style={{ overflowX: 'auto', border: '1px solid #e1e5eb', borderRadius: '12px' }}>
                    <table style={{ width: '100%', borderCollapse: 'collapse', textAlign: 'left', fontSize: '12px' }}>
                        <thead>
                            <tr style={{ background: '#0b1929', color: '#fff' }}>
                                <th style={{ padding: '12px', border: '1px solid #223' }}>Student Name</th>
                                {daysArray.map(d => (
                                    <th key={d} style={{ padding: '6px', border: '1px solid #223', textAlign: 'center', minWidth: '30px' }}>{d}</th>
                                ))}
                            </tr>
                        </thead>
                        <tbody>
                            {activeClass.students.map(student => (
                                <tr key={student} style={{ borderBottom: '1px solid #eee' }}>
                                    <td style={{ padding: '10px 12px', fontWeight: '600', background: '#f8fafc', borderRight: '1px solid #e1e5eb' }}>{student}</td>
                                    {daysArray.map(d => {
                                        const dStr = d < 10 ? `0${d}` : d;
                                        const dateKey = `${year}-${month < 10 ? `0${month}` : month}-${dStr}`;
                                        const attKey = `${activeClass.id}_${dateKey}`;
                                        const status = attendance[attKey]?.[student] || '-';
                                        const isDayHoliday = holidays[dateKey];

                                        let char = '-', bg = '#fff', text = '#333';
                                        if (isDayHoliday) { char = 'H'; bg = '#fffbeb'; text = '#d97706'; }
                                        else if (status === 'Present') { char = 'P'; bg = '#ecfdf5'; text = '#059669'; }
                                        else if (status === 'Absent') { char = 'A'; bg = '#fef2f2'; text = '#dc2626'; }
                                        else if (status === 'Late') { char = 'L'; bg = '#fffbeb'; text = '#d97706'; }

                                        return (
                                            <td key={d} style={{ padding: '6px', textAlign: 'center', background: bg, color: text, borderRight: '1px solid #eee', fontWeight: '700' }}>{char}</td>
                                        );
                                    })}
                                </tr>
                            ))}
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    );
}

// Render initialization onto root mount node
const rootElement = document.getElementById('attendance-root'); // Matches Blade node ID perfectly
if (rootElement) {
    const root = ReactDOM.createRoot(rootElement);
    root.render(
        <React.StrictMode>
            <App /> {/* Renders your primary state-driven component safely */}
        </React.StrictMode>
    );
}
