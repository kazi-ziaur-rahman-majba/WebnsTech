import React, { createContext, useContext } from 'react';
import Header from '../Components/Header';
import Footer from '../Components/Footer';
import GoToTop from '../Components/GoToTop';
import PageSeoHead from '../Components/PageSeoHead';
import LeftSocialIcons from '../Components/LeftSocialIcons';

const LayoutContext = createContext(false);

export default function FrontendLayout({ title, children }) {
    const isInsidePersistentLayout = useContext(LayoutContext);

    if (isInsidePersistentLayout) {
        return (
            <>
                <PageSeoHead title={title} />
                {children}
            </>
        );
    }

    return (
        <LayoutContext.Provider value={true}>
            <PageSeoHead title={title} />
            <div id="wrapper">
                <Header />
                <LeftSocialIcons />
                <main>{children}</main>
                <Footer />
            </div>
            <GoToTop />
        </LayoutContext.Provider>
    );
}
